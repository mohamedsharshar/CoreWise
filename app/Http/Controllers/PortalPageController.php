<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\EmployeeDocument;
use App\Models\EmployeeSalary;
use App\Models\LeaveRequest;
use App\Models\Task;
use App\Models\TaskTimeLog;
use App\Models\User;
use App\Support\PortalMarketingPages;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class PortalPageController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function pricing()
    {
        return view('public.pricing');
    }

    public function robots()
    {
        $content = "# Robots.txt for Corewise - Smart HR Management System\n";
        $content .= '# Website: '.url('/')."\n\n";
        $content .= "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Crawl-delay: 10\n\n";
        $content .= "# Disallow admin and sensitive areas\n";
        $content .= "Disallow: /dashboard/\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /api/\n";
        $content .= "Disallow: /livewire/\n";
        $content .= "Disallow: /storage/\n";
        $content .= "Disallow: /vendor/\n";
        $content .= "Disallow: /login\n";
        $content .= "Disallow: /register\n";
        $content .= "Disallow: /password/\n";
        $content .= "Disallow: /logout\n\n";
        $content .= "# Allow public assets\n";
        $content .= "Allow: /css/\n";
        $content .= "Allow: /js/\n";
        $content .= "Allow: /images/\n";
        $content .= "Allow: /fonts/\n\n";
        $content .= "# Disallow search parameters\n";
        $content .= "Disallow: /*?*\n";
        $content .= "Allow: /*?lang=*\n\n";
        $content .= "# Sitemap\n";
        $content .= 'Sitemap: '.url('/sitemap.xml')."\n\n";
        $content .= "# Host (preferred domain)\n";
        $content .= 'Host: '.parse_url(url('/'), PHP_URL_HOST)."\n";

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    public function refreshCsrf()
    {
        return response()->json(['token' => csrf_token()]);
    }

    public function help()
    {
        $user = Auth::user();

        return $this->renderPageView('help', [
            'dashboardHomeUrl' => $this->dashboardHomeUrl($user),
            'quickLinks' => $this->buildHelpQuickLinks($user),
            'supportChannels' => $this->buildSupportChannels($user),
            'guides' => $this->buildGuides(),
            'faqs' => trans('pages.help.faqs'),
        ]);
    }

    public function terms()
    {
        return $this->renderPolicyPage('terms');
    }

    public function privacy()
    {
        return $this->renderPolicyPage('privacy');
    }

    public function security()
    {
        return $this->renderPolicyPage('security');
    }

    public function solution(string $page)
    {
        return $this->renderMarketingPage('solutions', $page);
    }

    public function resource(string $page)
    {
        return $this->renderMarketingPage('resources', $page);
    }

    public function company(string $page)
    {
        return $this->renderMarketingPage('company', $page);
    }

    public function market(string $page)
    {
        return $this->renderMarketingPage('markets', $page);
    }

    public function special(string $page = 'demo')
    {
        return $this->renderMarketingPage('special', $page);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        \App\Models\ContactMessage::create($validated);

        return back()->with('success', app()->getLocale() === 'ar' ? 'تم إرسال رسالتك بنجاح، سنتواصل معك قريباً!' : 'Your message has been sent successfully. We will contact you soon!');
    }

    public function reports(Request $request)
    {
        $month = $request->input('month');

        if (! is_string($month) || ! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $reportUntil = now()->lt($endDate) ? now()->copy()->endOfDay() : $endDate->copy()->endOfDay();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $companyId = $user->company_id;

        $canManageReports = $user->hasRole('admin') || $user->hasRole('super-admin');
        $allowedScopes = ['employees', 'hr', 'user'];
        $reportScope = $request->input('scope', 'employees');
        if (! in_array($reportScope, $allowedScopes, true)) {
            $reportScope = 'employees';
        }
        $reportUserId = $request->input('user_id');
        $reportUsers = collect();

        if ($canManageReports) {
            $reportUsers = User::query()
                ->where('company_id', $companyId)
                ->where('employment_status', 'active')
                ->whereDoesntHave('roles', function ($query) {
                    $query->whereIn('name', ['candidate', 'admin', 'super-admin']);
                })
                ->orderBy('name')
                ->get(['id', 'name', 'job_title']);
        }

        $employeesQuery = User::query()
            ->where('company_id', $companyId)
            ->whereDoesntHave('roles', function ($query) {
                $query->where('name', 'candidate');
            });

        $activeEmployeesQuery = (clone $employeesQuery)->where('employment_status', 'active');

        $employeeIds = (clone $employeesQuery)->pluck('id');
        $activeEmployeeIds = (clone $activeEmployeesQuery)->pluck('id');

        $workingDays = $this->countWorkingDays($startDate, $reportUntil);
        $expectedAttendanceDays = $workingDays * $activeEmployeeIds->count();

        $attendanceBase = Attendance::query()
            ->whereIn('user_id', $activeEmployeeIds)
            ->whereBetween('date', [$startDate->copy()->startOfDay(), $reportUntil]);

        $leaveBase = LeaveRequest::query()
            ->whereIn('user_id', $activeEmployeeIds)
            ->where(function ($query) use ($startDate, $reportUntil) {
                $query
                    ->whereBetween('start_date', [$startDate, $reportUntil])
                    ->orWhereBetween('end_date', [$startDate, $reportUntil])
                    ->orWhere(function ($nested) use ($startDate, $reportUntil) {
                        $nested
                            ->whereDate('start_date', '<', $startDate)
                            ->whereDate('end_date', '>', $reportUntil);
                    });
            });

        $taskBase = Task::query()->whereIn('assigned_to', $activeEmployeeIds);
        $timeLogBase = TaskTimeLog::query()
            ->whereIn('user_id', $activeEmployeeIds)
            ->whereBetween('started_at', [$startDate->copy()->startOfDay(), $reportUntil]);

        $documentBase = EmployeeDocument::query()
            ->whereHas('employee', function ($query) use ($activeEmployeeIds) {
                $query->whereIn('id', $activeEmployeeIds);
            })
            ->whereBetween('created_at', [$startDate->copy()->startOfDay(), $reportUntil]);

        $salaryBase = EmployeeSalary::query()
            ->whereIn('user_id', $activeEmployeeIds)
            ->where('is_active', true);

        $presentDays = (clone $attendanceBase)->whereIn('status', Attendance::ATTENDED_STATUSES)->count();
        $lateDays = (clone $attendanceBase)->where('is_late', true)->count();
        $absentDays = (clone $attendanceBase)->where('is_absent', true)->count();
        $overtimeHours = round((float) (clone $attendanceBase)->sum('overtime_hours'), 1);
        $attendanceHours = round((float) (clone $attendanceBase)->sum('total_hours'), 1);

        $approvedLeaveDays = round((float) (clone $leaveBase)->where('status', 'approved')->sum('total_days'), 1);
        $pendingLeaveRequests = (clone $leaveBase)->where('status', 'pending')->count();
        $approvedLeaveRequests = (clone $leaveBase)->where('status', 'approved')->count();
        $rejectedLeaveRequests = (clone $leaveBase)->where('status', 'rejected')->count();

        $openTasks = (clone $taskBase)->whereIn('status', ['todo', 'in_progress', 'review'])->count();
        $overdueTasks = (clone $taskBase)->whereDate('due_date', '<', now())->whereNotIn('status', ['done', 'cancelled'])->count();
        $tasksCreatedThisMonth = (clone $taskBase)->whereBetween('created_at', [$startDate->copy()->startOfDay(), $reportUntil])->count();
        $completedTasksThisMonth = (clone $taskBase)->where('status', 'done')->whereBetween('completed_at', [$startDate->copy()->startOfDay(), $reportUntil])->count();
        $trackedHours = round(((int) (clone $timeLogBase)->sum('duration_seconds')) / 3600, 1);

        $documentsUploaded = (clone $documentBase)->count();
        $pendingDocuments = EmployeeDocument::query()
            ->whereHas('employee', function ($query) use ($activeEmployeeIds) {
                $query->whereIn('id', $activeEmployeeIds);
            })
            ->where('status', 'pending')
            ->count();
        $expiringDocuments = EmployeeDocument::query()
            ->whereHas('employee', function ($query) use ($activeEmployeeIds) {
                $query->whereIn('id', $activeEmployeeIds);
            })
            ->whereBetween('expiry_date', [today(), today()->copy()->addDays(30)])
            ->count();

        $netPayroll = round((float) (clone $salaryBase)->sum('net_salary'), 2);
        $grossPayroll = round((float) (clone $salaryBase)->sum('gross_salary'), 2);
        $currency = (clone $salaryBase)->value('currency') ?: 'EGP';

        $overview = [
            'total_employees' => $employeeIds->count(),
            'active_employees' => $activeEmployeeIds->count(),
            'new_hires' => (clone $activeEmployeesQuery)
                ->whereBetween('hire_date', [$startDate->toDateString(), $reportUntil->toDateString()])
                ->count(),
            'attendance_rate' => $expectedAttendanceDays > 0
                ? round(($presentDays / $expectedAttendanceDays) * 100, 1)
                : 0,
            'approved_leave_days' => $approvedLeaveDays,
            'task_completion_rate' => $tasksCreatedThisMonth > 0
                ? round(($completedTasksThisMonth / $tasksCreatedThisMonth) * 100, 1)
                : 0,
            'net_payroll' => $netPayroll,
            'tracked_hours' => $trackedHours,
            'working_days' => $workingDays,
        ];

        $attendanceMetrics = [
            'present_days' => $presentDays,
            'late_days' => $lateDays,
            'absent_days' => $absentDays,
            'overtime_hours' => $overtimeHours,
            'total_hours' => $attendanceHours,
            'average_hours' => $presentDays > 0 ? round($attendanceHours / $presentDays, 1) : 0,
        ];

        $leaveMetrics = [
            'pending_requests' => $pendingLeaveRequests,
            'approved_requests' => $approvedLeaveRequests,
            'rejected_requests' => $rejectedLeaveRequests,
        ];

        $taskMetrics = [
            'open_tasks' => $openTasks,
            'overdue_tasks' => $overdueTasks,
            'completed_tasks' => $completedTasksThisMonth,
            'tracked_hours' => $trackedHours,
        ];

        $documentMetrics = [
            'documents_uploaded' => $documentsUploaded,
            'pending_documents' => $pendingDocuments,
            'expiring_documents' => $expiringDocuments,
            'gross_payroll' => $grossPayroll,
            'net_payroll' => $netPayroll,
            'currency' => $currency,
        ];

        $leaveTypes = (clone $leaveBase)
            ->selectRaw('leave_type, SUM(total_days) as total_days')
            ->where('status', 'approved')
            ->groupBy('leave_type')
            ->orderByDesc('total_days')
            ->get()
            ->map(function ($row) {
                return [
                    'label' => __('attendance.'.$row->leave_type),
                    'days' => (float) $row->total_days,
                ];
            })
            ->values();

        $departmentBreakdown = $this->buildDepartmentBreakdown(
            (clone $activeEmployeesQuery)->get(['id', 'department']),
            $startDate,
            $reportUntil,
            $workingDays
        );

        $attentionItems = $this->buildAttentionItems($activeEmployeeIds, $startDate, $reportUntil);

        return $this->renderPageView('reports', [
            'month' => $month,
            'canManageReports' => $canManageReports,
            'reportScope' => $reportScope,
            'reportUserId' => $reportUserId,
            'reportUsers' => $reportUsers,
            'overview' => $overview,
            'attendanceMetrics' => $attendanceMetrics,
            'leaveMetrics' => $leaveMetrics,
            'taskMetrics' => $taskMetrics,
            'documentMetrics' => $documentMetrics,
            'leaveTypes' => $leaveTypes,
            'departmentBreakdown' => $departmentBreakdown,
            'attentionItems' => $attentionItems,
        ]);
    }

    private function renderPolicyPage(string $key)
    {
        $policy = trans('pages.policies.'.$key);

        abort_unless(is_array($policy) && ! empty($policy), 404);

        return $this->renderPageView('policy', [
            'policy' => $policy,
            'dashboardHomeUrl' => $this->dashboardHomeUrl(Auth::user()),
        ]);
    }

    private function renderMarketingPage(string $group, string $slug)
    {
        $pages = PortalMarketingPages::make();
        $page = $pages[$group][$slug] ?? null;

        abort_unless(is_array($page) && ! empty($page), 404);

        $exactViewName = "marketing_{$group}_".str_replace('-', '_', $slug);
        $exactPath = resource_path('views/pages/'.$exactViewName.'.blade.php');

        $groupViewName = "marketing_{$group}";
        $groupPath = resource_path('views/pages/'.$groupViewName.'.blade.php');

        if (is_file($exactPath)) {
            $viewName = $exactViewName;
        } elseif (is_file($groupPath)) {
            $viewName = $groupViewName;
        } else {
            $viewName = 'marketing';
        }

        return $this->renderPageView($viewName, [
            'page' => $page,
            'pageGroup' => $group,
            'pageSlug' => $slug,
            'dashboardHomeUrl' => $this->dashboardHomeUrl(Auth::user()),
            'supportEmail' => config('mail.from.address') ?: 'support@corewise.local',
        ]);
    }

    private function renderPageView(string $name, array $data = [])
    {
        $path = resource_path('views/pages/'.$name.'.blade.php');

        abort_unless(is_file($path), 404);

        return view()->file($path, $data);
    }

    private function dashboardHomeUrl(?User $user): ?string
    {
        if (! $user) {
            return null;
        }

        if ($user->hasRole(['admin', 'super-admin'])) {
            return route('dashboard.admin');
        }

        if ($user->hasRole('hr')) {
            return route('dashboard.hr');
        }

        return route('dashboard');
    }

    private function buildHelpQuickLinks(?User $user): array
    {
        if (! $user) {
            return [
                [
                    'title' => __('auth.login'),
                    'description' => __('pages.help.links.login'),
                    'href' => route('login'),
                    'icon' => 'fa-right-to-bracket',
                ],
                [
                    'title' => __('auth.create_account'),
                    'description' => __('pages.help.links.register'),
                    'href' => route('register'),
                    'icon' => 'fa-user-plus',
                ],
                [
                    'title' => __('navbar.market_menu.pricing'),
                    'description' => __('pages.help.links.pricing'),
                    'href' => route('pricing'),
                    'icon' => 'fa-tags',
                ],
                [
                    'title' => __('navbar.careers'),
                    'description' => __('pages.help.links.careers'),
                    'href' => route('careers.index'),
                    'icon' => 'fa-briefcase',
                ],
            ];
        }

        $isAdmin = $user->hasRole(['admin', 'super-admin']);
        $attendanceTitle = $isAdmin
            ? __('dashboard.nav.attendance_management')
            : __('dashboard.attendance');
        $attendanceHref = $isAdmin
            ? route('admin.attendance.management')
            : route('dashboard.attendance');

        $links = [
            [
                'title' => $attendanceTitle,
                'description' => __('pages.help.links.attendance'),
                'href' => $attendanceHref,
                'icon' => 'fa-calendar-check',
            ],
            [
                'title' => __('dashboard.nav.jobs'),
                'description' => __('pages.help.links.tasks'),
                'href' => route('dashboard.jobs'),
                'icon' => 'fa-list-check',
            ],
            [
                'title' => __('dashboard.nav.chat'),
                'description' => __('pages.help.links.chat'),
                'href' => route('dashboard.chat'),
                'icon' => 'fa-comments',
            ],
            [
                'title' => __('dashboard.file_manager'),
                'description' => __('pages.help.links.documents'),
                'href' => route('dashboard.file-manager'),
                'icon' => 'fa-folder-open',
            ],
            [
                'title' => 'OCR',
                'description' => __('pages.help.links.ocr'),
                'href' => route('dashboard.ocr'),
                'icon' => 'fa-file-image',
            ],
            [
                'title' => __('dashboard.nav.settings'),
                'description' => __('pages.help.links.settings'),
                'href' => route('dashboard.settings'),
                'icon' => 'fa-gear',
            ],
        ];

        if ($user->hasRole(['admin', 'super-admin'])) {
            $links[] = [
                'title' => __('dashboard.reports'),
                'description' => __('pages.help.links.reports'),
                'href' => route('admin.reports.index'),
                'icon' => 'fa-chart-pie',
            ];
        } elseif ($user->hasRole('hr')) {
            $links[] = [
                'title' => __('dashboard.reports'),
                'description' => __('pages.help.links.reports'),
                'href' => route('dashboard.reports'),
                'icon' => 'fa-chart-pie',
            ];
        }

        return $links;
    }

    private function buildSupportChannels(?User $user): array
    {
        $email = config('mail.from.address') ?: 'support@corewise.local';

        $channels = [
            [
                'title' => __('pages.help.channels.help_center.title'),
                'description' => __('pages.help.channels.help_center.description'),
                'href' => route('help').'#guides',
                'icon' => 'fa-book-open',
            ],
            [
                'title' => __('pages.help.channels.email.title'),
                'description' => __('pages.help.channels.email.description', ['email' => $email]),
                'href' => 'mailto:'.$email,
                'icon' => 'fa-envelope',
            ],
        ];

        if ($user) {
            $channels[] = [
                'title' => __('pages.help.channels.chat.title'),
                'description' => __('pages.help.channels.chat.description'),
                'href' => route('dashboard.chat'),
                'icon' => 'fa-comments',
            ];

            $channels[] = [
                'title' => __('pages.help.channels.chatbot.title'),
                'description' => __('pages.help.channels.chatbot.description'),
                'href' => route('chatbot.index'),
                'icon' => 'fa-robot',
            ];
        }

        return $channels;
    }

    private function buildGuides(): array
    {
        $anchors = [
            'attendance' => 'attendance-guide',
            'payroll' => 'payroll-guide',
            'ats' => 'ats-guide',
            'performance' => 'performance-guide',
            'mobile' => 'mobile-guide',
            'documents' => 'documents-guide',
        ];

        return collect(trans('pages.help.guides'))
            ->map(function ($guide, $key) use ($anchors) {
                $guide['anchor'] = $anchors[$key] ?? $key;

                return $guide;
            })
            ->values()
            ->all();
    }

    private function buildDepartmentBreakdown(Collection $employees, Carbon $startDate, Carbon $reportUntil, int $workingDays): Collection
    {
        return $employees
            ->groupBy(function ($employee) {
                return $employee->department ?: __('pages.reports.no_department');
            })
            ->map(function (Collection $group, string $department) use ($startDate, $reportUntil, $workingDays) {
                $ids = $group->pluck('id');
                $presentDays = Attendance::query()
                    ->whereIn('user_id', $ids)
                    ->whereBetween('date', [$startDate->copy()->startOfDay(), $reportUntil])
                    ->whereIn('status', Attendance::ATTENDED_STATUSES)
                    ->count();

                $lateDays = Attendance::query()
                    ->whereIn('user_id', $ids)
                    ->whereBetween('date', [$startDate->copy()->startOfDay(), $reportUntil])
                    ->where('is_late', true)
                    ->count();

                $openTasks = Task::query()
                    ->whereIn('assigned_to', $ids)
                    ->whereIn('status', ['todo', 'in_progress', 'review'])
                    ->count();

                $expectedDays = max(1, $group->count() * $workingDays);

                return [
                    'name' => $department,
                    'employees' => $group->count(),
                    'open_tasks' => $openTasks,
                    'late_days' => $lateDays,
                    'attendance_rate' => round(($presentDays / $expectedDays) * 100, 1),
                ];
            })
            ->sortByDesc('employees')
            ->values();
    }

    private function buildAttentionItems(Collection $employeeIds, Carbon $startDate, Carbon $reportUntil): Collection
    {
        return Attendance::query()
            ->selectRaw('user_id, SUM(CASE WHEN is_absent = 1 THEN 1 ELSE 0 END) as absent_days, SUM(CASE WHEN is_late = 1 THEN 1 ELSE 0 END) as late_days, SUM(late_minutes) as late_minutes')
            ->whereIn('user_id', $employeeIds)
            ->whereBetween('date', [$startDate->copy()->startOfDay(), $reportUntil])
            ->groupBy('user_id')
            ->with('user:id,name,job_title')
            ->get()
            ->map(function ($row) {
                return [
                    'name' => $row->user?->name,
                    'job_title' => $row->user?->job_title,
                    'absent_days' => (int) $row->absent_days,
                    'late_days' => (int) $row->late_days,
                    'late_minutes' => (int) $row->late_minutes,
                ];
            })
            ->filter(function (array $row) {
                return $row['name'] && ($row['absent_days'] > 0 || $row['late_days'] > 0);
            })
            ->sortByDesc(function (array $row) {
                return ($row['absent_days'] * 1000) + ($row['late_days'] * 10) + $row['late_minutes'];
            })
            ->take(5)
            ->values();
    }

    private function countWorkingDays(Carbon $startDate, Carbon $endDate): int
    {
        $workingDays = 0;
        $cursor = $startDate->copy()->startOfDay();
        $lastDay = $endDate->copy()->startOfDay();

        while ($cursor->lte($lastDay)) {
            if (! in_array($cursor->dayOfWeek, [5, 6], true)) {
                $workingDays++;
            }

            $cursor->addDay();
        }

        return $workingDays;
    }
}
