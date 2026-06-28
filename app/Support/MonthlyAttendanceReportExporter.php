<?php

namespace App\Support;

use App\Models\Attendance;
use App\Models\User;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class MonthlyAttendanceReportExporter
{
    public static function collect(int $companyId, string $month, ?int $userId = null): array
    {
        $usersQuery = User::query()
            ->where('company_id', $companyId)
            ->where('employment_status', 'active')
            ->orderBy('name');

        if ($userId) {
            $usersQuery->whereKey($userId);
        }

        return self::collectFromUsersQuery($usersQuery, $companyId, $month);
    }

    public static function collectForUsers(int $companyId, string $month, array $userIds): array
    {
        $usersQuery = User::query()
            ->where('company_id', $companyId)
            ->where('employment_status', 'active')
            ->orderBy('name');

        if (empty($userIds)) {
            $usersQuery->whereRaw('1 = 0');
        } else {
            $usersQuery->whereIn('id', $userIds);
        }

        return self::collectFromUsersQuery($usersQuery, $companyId, $month);
    }

    private static function collectFromUsersQuery($usersQuery, int $companyId, string $month): array
    {
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        $effectiveEndDate = $endDate->isFuture() ? now()->endOfDay() : $endDate->copy()->endOfDay();

        $users = $usersQuery->get();
        $workingDays = self::countWorkingDaysInRange($startDate->copy(), $effectiveEndDate->copy());

        $attendances = Attendance::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->whereBetween('date', [$startDate, $effectiveEndDate])
            ->with('user:id,name,job_title')
            ->orderBy('date')
            ->orderBy('user_id')
            ->get();

        $attendancesByUser = $attendances->groupBy('user_id');

        $employees = $users->map(function (User $user) use ($attendancesByUser, $workingDays) {
            $userAttendances = $attendancesByUser->get($user->id, collect());
            $presentDays = $userAttendances->whereIn('status', Attendance::ATTENDED_STATUSES)->count();
            $lateDays = $userAttendances->where('is_late', true)->count();
            $absentDays = max(0, $workingDays - $presentDays);
            $attendancePercentage = $workingDays > 0 ? round(($presentDays / $workingDays) * 100, 1) : 0;

            return [
                'id' => $user->id,
                'name' => $user->name,
                'job_title' => $user->job_title ?? 'Employee',
                'present_days' => $presentDays,
                'late_days' => $lateDays,
                'absent_days' => $absentDays,
                'working_days' => $workingDays,
                'total_hours' => round((float) $userAttendances->sum('total_hours'), 2),
                'attendance_percentage' => $attendancePercentage,
            ];
        })->values()->all();

        $details = $attendances->map(function (Attendance $attendance) {
            return [
                'employee_name' => optional($attendance->user)->name,
                'job_title' => optional($attendance->user)->job_title ?? 'Employee',
                'date' => optional($attendance->date)->format('Y-m-d'),
                'status' => $attendance->status,
                'check_in_time' => optional($attendance->check_in_time)->format('Y-m-d H:i:s'),
                'check_out_time' => optional($attendance->check_out_time)->format('Y-m-d H:i:s'),
                'total_hours' => $attendance->total_hours,
                'late_minutes' => (int) $attendance->late_minutes,
                'early_leave_minutes' => (int) $attendance->early_leave_minutes,
                'overtime_hours' => $attendance->overtime_hours,
                'notes' => $attendance->notes,
            ];
        })->values()->all();

        return [
            'month' => $month,
            'month_label' => $startDate->translatedFormat('F Y'),
            'company_id' => $companyId,
            'working_days' => $workingDays,
            'employees_count' => count($employees),
            'employees' => $employees,
            'details' => $details,
        ];
    }

    public static function buildCsv(array $reportData): string
    {
        $stream = fopen('php://temp', 'r+');
        if (! $stream) {
            return '';
        }

        fwrite($stream, "\xEF\xBB\xBF");

        fputcsv($stream, ['Monthly Attendance Report', $reportData['month_label']]);
        fputcsv($stream, ['Company ID', $reportData['company_id']]);
        fputcsv($stream, ['Working Days', $reportData['working_days']]);
        fputcsv($stream, ['Active Employees', $reportData['employees_count']]);
        fputcsv($stream, []);

        fputcsv($stream, ['Employee Summary']);
        fputcsv($stream, [
            'Employee',
            'Job Title',
            'Present Days',
            'Late Days',
            'Absent Days',
            'Working Days',
            'Total Hours',
            'Attendance Percentage',
        ]);

        foreach ($reportData['employees'] as $employee) {
            fputcsv($stream, [
                $employee['name'],
                $employee['job_title'],
                $employee['present_days'],
                $employee['late_days'],
                $employee['absent_days'],
                $employee['working_days'],
                $employee['total_hours'],
                $employee['attendance_percentage'].'%',
            ]);
        }

        fputcsv($stream, []);
        fputcsv($stream, ['Attendance Details']);
        fputcsv($stream, [
            'Employee',
            'Job Title',
            'Date',
            'Status',
            'Check In',
            'Check Out',
            'Total Hours',
            'Late Minutes',
            'Early Leave Minutes',
            'Overtime Hours',
            'Notes',
        ]);

        foreach ($reportData['details'] as $row) {
            fputcsv($stream, [
                $row['employee_name'],
                $row['job_title'],
                $row['date'],
                $row['status'],
                $row['check_in_time'],
                $row['check_out_time'],
                $row['total_hours'],
                $row['late_minutes'],
                $row['early_leave_minutes'],
                $row['overtime_hours'],
                $row['notes'],
            ]);
        }

        rewind($stream);
        $csv = stream_get_contents($stream) ?: '';
        fclose($stream);

        return $csv;
    }

    public static function buildPdf(array $reportData): string
    {
        return LaravelMpdf::loadView('exports.monthly-attendance-report-pdf', [
            'reportData' => $reportData,
        ], [], ['orientation' => 'L'])->output();
    }

    public static function storeForArchive(array $reportData): array
    {
        $companyId = (int) $reportData['company_id'];
        $month = (string) $reportData['month'];
        $baseDir = "reports/attendance/{$companyId}/{$month}";
        $baseName = "attendance-report-{$month}";

        $csvPath = "{$baseDir}/{$baseName}.csv";
        $pdfPath = "{$baseDir}/{$baseName}.pdf";

        Storage::disk('public')->put($csvPath, self::buildCsv($reportData));
        Storage::disk('public')->put($pdfPath, self::buildPdf($reportData));

        return [
            'csv_path' => $csvPath,
            'pdf_path' => $pdfPath,
            'csv_url' => Storage::url($csvPath),
            'pdf_url' => Storage::url($pdfPath),
        ];
    }

    private static function countWorkingDaysInRange(Carbon $startDate, Carbon $endDate): int
    {
        $workingDays = 0;
        $current = $startDate->copy()->startOfDay();
        $last = $endDate->copy()->startOfDay();

        while ($current->lte($last)) {
            if (! in_array($current->dayOfWeek, [5, 6], true)) {
                $workingDays++;
            }
            $current->addDay();
        }

        return $workingDays;
    }
}
