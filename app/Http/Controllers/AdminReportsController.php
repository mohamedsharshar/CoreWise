<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\MonthlyAttendanceReportExporter;
use Illuminate\Http\Request;

class AdminReportsController extends Controller
{
    public function index(Request $request)
    {
        $month = $this->normalizeMonth($request->input('month'));
        $scope = $request->input('scope', 'employees');
        $userId = $request->input('user_id');

        $companyId = (int) auth()->user()->company_id;
        $users = $this->buildSelectableUsers($companyId);

        return view('admin.reports', [
            'month' => $month,
            'scope' => $scope,
            'userId' => $userId,
            'users' => $users,
        ]);
    }

    public function exportAttendance(Request $request)
    {
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'scope' => ['required', 'in:employees,hr,user'],
            'user_id' => ['nullable', 'integer', 'required_if:scope,user'],
            'format' => ['nullable', 'in:csv,pdf'],
        ]);

        $companyId = (int) auth()->user()->company_id;
        $month = $validated['month'];
        $scope = $validated['scope'];
        $userId = $validated['user_id'] ?? null;
        $format = $validated['format'] ?? 'csv';

        $reportData = $this->buildAttendanceReportData($companyId, $month, $scope, $userId);
        $fileBase = $this->buildFileBaseName($month, $scope, $userId);

        if ($format === 'pdf') {
            return response(
                MonthlyAttendanceReportExporter::buildPdf($reportData),
                200,
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => "attachment; filename=\"{$fileBase}.pdf\"",
                ]
            );
        }

        return response(
            MonthlyAttendanceReportExporter::buildCsv($reportData),
            200,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$fileBase}.csv\"",
            ]
        );
    }

    public function printAttendance(Request $request)
    {
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'scope' => ['required', 'in:employees,hr,user'],
            'user_id' => ['nullable', 'integer', 'required_if:scope,user'],
        ]);

        $companyId = (int) auth()->user()->company_id;
        $month = $validated['month'];
        $scope = $validated['scope'];
        $userId = $validated['user_id'] ?? null;

        $reportData = $this->buildAttendanceReportData($companyId, $month, $scope, $userId);
        $fileBase = $this->buildFileBaseName($month, $scope, $userId);

        return response(
            MonthlyAttendanceReportExporter::buildPdf($reportData),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => "inline; filename=\"{$fileBase}.pdf\"",
            ]
        );
    }

    private function normalizeMonth(?string $month): string
    {
        if (! is_string($month) || ! preg_match('/^\d{4}-\d{2}$/', $month)) {
            return now()->format('Y-m');
        }

        return $month;
    }

    private function buildSelectableUsers(int $companyId)
    {
        return User::query()
            ->where('company_id', $companyId)
            ->where('employment_status', 'active')
            ->whereDoesntHave('roles', function ($query) {
                $query->whereIn('name', ['candidate', 'admin', 'super-admin']);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'job_title']);
    }

    private function buildAttendanceReportData(int $companyId, string $month, string $scope, ?int $userId): array
    {
        if ($scope === 'user' && $userId) {
            $this->assertUserInCompany($companyId, $userId);

            return MonthlyAttendanceReportExporter::collect($companyId, $month, $userId);
        }

        $userIds = $this->resolveUserIds($companyId, $scope);

        return MonthlyAttendanceReportExporter::collectForUsers($companyId, $month, $userIds);
    }

    private function resolveUserIds(int $companyId, string $scope): array
    {
        $query = User::query()
            ->where('company_id', $companyId)
            ->where('employment_status', 'active')
            ->whereDoesntHave('roles', function ($query) {
                $query->where('name', 'candidate');
            });

        if ($scope === 'employees') {
            $query->whereDoesntHave('roles', function ($query) {
                $query->whereIn('name', ['hr', 'admin', 'super-admin']);
            });
        }

        if ($scope === 'hr') {
            $query->whereHas('roles', function ($query) {
                $query->where('name', 'hr');
            });
        }

        return $query->pluck('id')->all();
    }

    private function assertUserInCompany(int $companyId, int $userId): void
    {
        $exists = User::query()
            ->where('company_id', $companyId)
            ->whereKey($userId)
            ->exists();

        if (! $exists) {
            abort(404);
        }
    }

    private function buildFileBaseName(string $month, string $scope, ?int $userId): string
    {
        $stamp = now()->format('Ymd-His');
        $scopeLabel = $scope === 'user' && $userId ? "user-{$userId}" : $scope;

        return "attendance-report-{$month}-{$scopeLabel}-{$stamp}";
    }
}
