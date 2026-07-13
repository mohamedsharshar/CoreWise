<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Mail\MonthlyAttendanceInsightMail;
use App\Models\Attendance;
use App\Models\User;
use App\Support\MonthlyAttendanceReportExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AttendanceAutomationController extends Controller
{
    public function processMonthlyInsights(Request $request)
    {
        $token = (string) config('services.n8n.automation_token', '');
        if ($token !== '' && $request->header('X-Automation-Token') !== $token) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'company_id' => ['nullable', 'integer'],
            'admin_id' => ['nullable', 'integer'],
            'month' => ['nullable', 'date_format:Y-m'],
            'user_id' => ['nullable', 'integer'],
            'trigger_source' => ['nullable', 'string', 'max:50'],
        ]);

        // Support dry_run (preview) and explicit approval flag from automation payloads
        $isDryRun = filter_var($request->input('dry_run', false), FILTER_VALIDATE_BOOLEAN);
        $isApproved = $request->input('approved', null) === null ? true : filter_var($request->input('approved'), FILTER_VALIDATE_BOOLEAN);

        $month = $validated['month'] ?? now()->format('Y-m');
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        $effectiveEndDate = $endDate->isFuture() ? now()->endOfDay() : $endDate->copy()->endOfDay();
        $monthLabel = $startDate->translatedFormat('F Y');

        $companyId = $validated['company_id'] ?? null;

        // If company_id is missing in payload (common in manual/cron runs),
        // infer it from user_id or admin_id when available.
        if (! $companyId && ! empty($validated['user_id'])) {
            $companyId = User::query()->whereKey($validated['user_id'])->value('company_id');
        }
        if (! $companyId && ! empty($validated['admin_id'])) {
            $companyId = User::query()->whereKey($validated['admin_id'])->value('company_id');
        }

        $usersQuery = User::query()
            ->where('employment_status', 'active');

        if ($companyId) {
            $usersQuery->where('company_id', $companyId);
        }

        if (! empty($validated['user_id'])) {
            $usersQuery->where('id', $validated['user_id']);
        }

        $users = $usersQuery->get();
        if ($users->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No active users found for this company.',
                'processed' => 0,
            ]);
        }

        $attendancesByUser = Attendance::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->whereBetween('date', [$startDate, $effectiveEndDate])
            ->get()
            ->groupBy('user_id');

        $workingDays = $this->countWorkingDaysInRange($startDate->copy(), $effectiveEndDate->copy());
        $processed = 0;
        $summary = [];
        $archive = null;

        $wouldSendCount = 0;
        foreach ($users as $user) {
            $attendances = $attendancesByUser->get($user->id, collect());
            $presentDays = $attendances->whereIn('status', Attendance::ATTENDED_STATUSES)->count();
            $lateDays = $attendances->where('is_late', true)->count();
            $absentDays = max(0, $workingDays - $presentDays);

            $attendanceRate = $workingDays > 0 ? round(($presentDays / $workingDays) * 100) : 0;
            $punctualityScore = $presentDays > 0
                ? max(0, 100 - round(($lateDays / $presentDays) * 100))
                : 0;
            $efficiencyScore = (int) round(($attendanceRate * 0.7) + ($punctualityScore * 0.3));

            [$performanceStatus, $recommendation, $notificationType] = $this->buildPerformanceInsight(
                $attendanceRate,
                $efficiencyScore,
                $absentDays,
                $lateDays
            );

            $message = sprintf(
                'تقرير %s: نسبة الحضور %s%%، الكفاءة %s/100 (%s). %s',
                $monthLabel,
                $attendanceRate,
                $efficiencyScore,
                $performanceStatus,
                $recommendation
            );

            // Only create notifications and send emails when not a dry-run preview
            if (! $isDryRun) {
                NotificationHelper::create(
                    $user->id,
                    $notificationType,
                    'تقرير الحضور الشهري',
                    $message,
                    'fa-solid fa-chart-line',
                    null, // Remove the link so it doesn't navigate away, or keep it to navigate to attendance? Let's remove it and handle via modal
                    [
                        'is_report' => true,
                        'report_data' => [
                            'month_label' => $monthLabel,
                            'attendance_rate' => $attendanceRate,
                            'efficiency_score' => $efficiencyScore,
                            'performance_status' => $performanceStatus,
                            'present_days' => $presentDays,
                            'late_days' => $lateDays,
                            'absent_days' => $absentDays,
                            'recommendation' => $recommendation,
                        ]
                    ]
                );

                // Only send emails if triggered by n8n cron (to avoid duplicates)
                $triggerSource = $validated['trigger_source'] ?? $request->input('mode', 'n8n');
                if (! empty($user->email)) {
                    if (in_array($triggerSource, ['n8n', 'monthly_cron'])) {
                        try {
                            Mail::to($user->email)->send(new MonthlyAttendanceInsightMail([
                                'employee_name' => $user->name,
                                'month' => $month,
                                'month_label' => $monthLabel,
                                'attendance_rate' => $attendanceRate,
                                'efficiency_score' => $efficiencyScore,
                                'performance_status' => $performanceStatus,
                                'present_days' => $presentDays,
                                'late_days' => $lateDays,
                                'absent_days' => $absentDays,
                                'recommendation' => $recommendation,
                            ]));
                        } catch (\Exception $e) {
                            \Log::error("Failed to send attendance email to {$user->email}: " . $e->getMessage());
                        }
                    }
                    $wouldSendCount++; // Keep count of valid emails processed
                }
            } else {
                // dry-run: count how many emails would be sent
                if (! empty($user->email)) {
                    $wouldSendCount++;
                }
            }

            $processed++;
            $summary[] = [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'attendance_rate' => $attendanceRate,
                'efficiency_score' => $efficiencyScore,
                'performance_status' => $performanceStatus,
                'would_send' => ! empty($user->email) && $isDryRun,
            ];
        }

        if ($companyId) {
            $reportData = MonthlyAttendanceReportExporter::collect((int) $companyId, $month);
            $archive = MonthlyAttendanceReportExporter::storeForArchive($reportData);

            $adminUsers = User::query()
                ->where('company_id', $companyId)
                ->where('employment_status', 'active')
                ->get()
                ->filter(fn (User $candidate) => $candidate->hasRole('admin'));

            foreach ($adminUsers as $admin) {
                NotificationHelper::create(
                    $admin->id,
                    'info',
                    'Monthly attendance archive ready',
                    "Monthly attendance files for {$month} are ready (CSV/PDF).",
                    'fa-solid fa-file-arrow-down',
                    route('admin.attendance.monthly-export', ['month' => $month, 'format' => 'csv'])
                );
            }
        }

        // Trigger n8n webhook if not a dry run and not triggered by n8n
        $triggerSource = $validated['trigger_source'] ?? $request->input('mode', 'n8n');
        if (! $isDryRun && !in_array($triggerSource, ['n8n', 'monthly_cron'])) {
            $webhookUrl = config('services.n8n.attendance_report_webhook', 'http://localhost:5678/webhook/attendance/monthly-report');
            try {
                Http::timeout(5)->post($webhookUrl, [
                    'company_id' => $companyId,
                    'user_id' => $validated['user_id'] ?? null,
                    'month' => $month,
                    'trigger_source' => $triggerSource,
                    'summary' => $summary,
                    'archive' => $archive ?? null,
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to trigger n8n attendance webhook: ' . $e->getMessage());
            }
        }

        $response = [
            'success' => true,
            'processed' => $processed,
            'company_id' => $companyId,
            'month' => $month,
            'trigger_source' => $validated['trigger_source'] ?? 'n8n',
            'summary' => $summary,
            'archive' => $archive ?? null,
            'dry_run' => $isDryRun,
        ];

        if ($isDryRun) {
            $response['would_send_count'] = $wouldSendCount;
        }

        return response()->json($response);
    }

    public function manualTrigger(Request $request)
    {
        $user = $request->user();
        if (! $user || ! method_exists($user, 'hasAnyRole') || ! $user->hasAnyRole(['admin', 'super-admin', 'hr'])) {
            abort(403, 'Forbidden');
        }

        // Ensure the automation token header is present so the main handler accepts this call
        $token = (string) config('services.n8n.automation_token', '');
        if ($token !== '') {
            $request->headers->set('X-Automation-Token', $token);
        }

        // Mark as manual trigger
        $merge = $request->all();
        $merge['trigger_source'] = $merge['trigger_source'] ?? 'manual';
        $request->merge($merge);

        return $this->processMonthlyInsights($request);
    }

    private function countWorkingDaysInRange(Carbon $startDate, Carbon $endDate): int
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

    private function buildPerformanceInsight(int $attendanceRate, int $efficiencyScore, int $absentDays, int $lateDays): array
    {
        if ($efficiencyScore >= 90) {
            return ['ممتاز', 'استمر على نفس المستوى المميز.', 'success'];
        }

        if ($efficiencyScore >= 75) {
            return ['جيد جدًا', 'أداء جيد، حاول تقليل التأخير للوصول للممتاز.', 'info'];
        }

        if ($efficiencyScore >= 60) {
            return ['مقبول', 'يرجى تحسين الالتزام بالحضور والانصراف في الشهر القادم.', 'warning'];
        }

        $recommendation = 'يوجد انخفاض واضح في الالتزام. يرجى تجنب تكرار الغياب والتأخير.';
        if ($absentDays >= 3 || $lateDays >= 4 || $attendanceRate < 60) {
            $recommendation = 'تنبيه: تكرار الغياب/التأخير مرتفع هذا الشهر. مطلوب تحسين فوري لتجنب أي إجراءات لاحقة.';
        }

        return ['يحتاج تحسين', $recommendation, 'warning'];
    }
}
