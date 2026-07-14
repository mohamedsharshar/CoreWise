<?php

use App\Http\Controllers\AdminReportsController;
use App\Http\Controllers\AttendanceAutomationController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ChatbotProxyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentFolderController;
use App\Http\Controllers\HrDashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\OcrController;
use App\Http\Controllers\PayrollAutomationController;
use App\Http\Controllers\PortalPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ShiftController;

use Illuminate\Support\Facades\Route;

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Robots.txt
Route::get('/robots.txt', [PortalPageController::class, 'robots']);

// Language Switcher
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Currency Switcher
Route::get('/currency/{country}', [\App\Http\Controllers\CurrencyController::class, 'switch'])->name('currency.switch');

// CSRF Token Refresh
Route::get('/refresh-csrf', [PortalPageController::class, 'refreshCsrf'])->middleware('web');

// ATS Webhook - Public endpoint for automation
Route::post('/webhook-test/ats/apply', [\App\Http\Controllers\AtsController::class, 'webhookApply'])->name('ats.webhook.apply');
Route::post('/webhook/ats/apply', [\App\Http\Controllers\AtsController::class, 'webhookApply'])->name('ats.webhook.n8n');
Route::post('/webhook/ats/update-scores', [\App\Http\Controllers\AtsController::class, 'updateScores'])->name('ats.webhook.scores');
Route::post('/webhook/attendance/monthly-insights', [AttendanceAutomationController::class, 'processMonthlyInsights'])
    ->name('attendance.webhook.monthly-insights');

// Payroll Automation Webhooks (n8n endpoints)
Route::prefix('/webhook/payroll')->name('payroll.webhook.')->group(function () {
    Route::get('/employees-data', [PayrollAutomationController::class, 'getEmployeesData'])->name('employees-data');
    Route::get('/attendance-summary', [PayrollAutomationController::class, 'getAttendanceSummary'])->name('attendance-summary');
    Route::get('/financial-transactions', [PayrollAutomationController::class, 'getFinancialTransactions'])->name('financial-transactions');
    Route::get('/overtime-records', [PayrollAutomationController::class, 'getOvertimeRecords'])->name('overtime-records');
    Route::get('/disciplinary-actions', [PayrollAutomationController::class, 'getDisciplinaryActions'])->name('disciplinary-actions');
    Route::get('/leave-data', [PayrollAutomationController::class, 'getLeaveData'])->name('leave-data');
    Route::post('/calculate', [PayrollAutomationController::class, 'triggerCalculation'])->name('calculate');
    Route::post('/approve', [PayrollAutomationController::class, 'approveRun'])->name('approve');
    Route::post('/send-payslips', [PayrollAutomationController::class, 'sendPayslips'])->name('send-payslips');
    Route::post('/automation-result', [PayrollAutomationController::class, 'receiveAutomationResult'])->name('automation-result');
    Route::get('/payslip/{id}/pdf', [PayrollAutomationController::class, 'downloadPayslipPdf'])->name('payslip-pdf');
});

Route::get('/', [PortalPageController::class, 'home'])->name('home');


// Careers & Jobs
Route::get('/careers', [\App\Http\Controllers\PublicJobApplicationController::class, 'listJobs'])->name('careers.index');
Route::get('/careers/job/{id}', [\App\Http\Controllers\PublicJobApplicationController::class, 'showJob'])->name('careers.job');
Route::get('/careers/apply/{jobId}', [\App\Http\Controllers\PublicJobApplicationController::class, 'showApplicationForm'])->name('public.apply');
Route::post('/careers/apply', [\App\Http\Controllers\PublicJobApplicationController::class, 'submitApplication'])->name('public.apply.submit');
Route::post('/careers/check-application', [\App\Http\Controllers\PublicJobApplicationController::class, 'checkExistingApplication'])->name('public.apply.check');
Route::get('/careers/thank-you', [\App\Http\Controllers\PublicJobApplicationController::class, 'thankYou'])->name('public.apply.thanks');

// Pricing Page
Route::get('/pricing', [PortalPageController::class, 'pricing'])->name('pricing');

// Shared pages
Route::get('/help', [PortalPageController::class, 'help'])->name('help');
Route::get('/terms', [PortalPageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PortalPageController::class, 'privacy'])->name('privacy');
Route::get('/security', [PortalPageController::class, 'security'])->name('security');
Route::get('/solutions/{page}', [PortalPageController::class, 'solution'])
    ->where('page', 'hr-system|payroll|attendance|ats|mobile|performance')
    ->name('solutions.show');

Route::get('/company/{page}', [PortalPageController::class, 'company'])
    ->where('page', 'about|team|contact|partners')
    ->name('company.show');
Route::post('/company/contact/submit', [PortalPageController::class, 'submitContact'])
    ->name('contact.submit');
Route::get('/markets/{page}', [PortalPageController::class, 'market'])
    ->where('page', 'mena|saudi|egypt|uae|kuwait|iraq|jordan')
    ->name('markets.show');

Route::get('/demo', [PortalPageController::class, 'special'])->defaults('page', 'demo')->name('demo');

// Stripe Webhook
Route::post('/stripe/webhook', [\App\Http\Controllers\SubscriptionController::class, 'stripeWebhook'])->name('stripe.webhook');

Route::middleware(['auth', 'verified'])->group(function () {

    // Subscription Checkout
    Route::get('/subscription/billing', [\App\Http\Controllers\SubscriptionController::class, 'billing'])->name('subscription.billing');
    Route::post('/subscription/checkout', [\App\Http\Controllers\SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::get('/subscription/success', [\App\Http\Controllers\SubscriptionController::class, 'success'])->name('subscription.success');
    Route::get('/subscription/cancel', [\App\Http\Controllers\SubscriptionController::class, 'cancel'])->name('subscription.cancel');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/profile/skills', [ProfileController::class, 'updateSkills'])->name('profile.skills.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Standalone Corewise Chatbot page (no dashboard sidebar)
    Route::view('/chatbot', 'chatbot.index')->name('chatbot.index');
    Route::post('/chatbot/upload-temp', [ChatbotProxyController::class, 'uploadTemp'])
        ->name('chatbot.upload_temp');
    Route::post('/chatbot/message', [ChatbotProxyController::class, 'message'])
        ->middleware('throttle:60,1')
        ->name('chatbot.message');

    // Document Routes (Profile)
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::patch('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::post('/documents/{document}/replace', [DocumentController::class, 'replace'])->name('documents.replace');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Employee Documents Management (HR / File Manager / Admin)
    Route::middleware(['role:hr|file_manager|admin|super-admin'])
        ->prefix('dashboard/employee-documents')
        ->name('dashboard.employee-documents.')
        ->group(function () {
            Route::get('/', [\App\Http\Controllers\EmployeeDocumentController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\EmployeeDocumentController::class, 'store'])->name('store');
            Route::get('/{document}', [\App\Http\Controllers\EmployeeDocumentController::class, 'show'])->name('show');
            Route::patch('/{document}', [\App\Http\Controllers\EmployeeDocumentController::class, 'update'])->name('update');
            Route::post('/{document}/approve', [\App\Http\Controllers\EmployeeDocumentController::class, 'approve'])->name('approve');
            Route::post('/{document}/reject', [\App\Http\Controllers\EmployeeDocumentController::class, 'reject'])->name('reject');
            Route::post('/{document}/access/grant', [\App\Http\Controllers\EmployeeDocumentController::class, 'grantAccess'])->name('access.grant');
            Route::post('/{document}/access/revoke', [\App\Http\Controllers\EmployeeDocumentController::class, 'revokeAccess'])->name('access.revoke');
            Route::get('/{document}/logs', [\App\Http\Controllers\EmployeeDocumentController::class, 'logs'])->name('logs');
            Route::get('/{document}/download', [\App\Http\Controllers\EmployeeDocumentController::class, 'download'])->name('download');
            Route::post('/{document}/analyze-resume', [\App\Http\Controllers\EmployeeDocumentController::class, 'analyzeResume'])->name('analyze-resume');
            Route::delete('/{document}', [\App\Http\Controllers\EmployeeDocumentController::class, 'destroy'])->name('destroy');
        });

    // Dashboard Routes Group
    Route::prefix('dashboard')->group(function () {

        // Main Employee Dashboard - Protected by employee session middleware
        Route::middleware(['employee.session'])->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        });

        // Admin Dashboard - Protected by Admin session middleware
        Route::middleware(['admin.session'])->group(function () {
            Route::get('/admin', [\App\Http\Controllers\AdminDashboardController::class, 'index'])->name('dashboard.admin');

            // Admin Company Management (Tenant Scoped)
            Route::prefix('admin/company')->name('admin.company.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\CompanyController::class, 'index'])->name('index');
                Route::put('/update', [\App\Http\Controllers\Admin\CompanyController::class, 'update'])->name('update');
                Route::post('/regenerate-code', [\App\Http\Controllers\Admin\CompanyController::class, 'regenerateCode'])->name('regenerate-code');
            });

            // Admin User Management (Tenant Scoped)
            Route::prefix('admin/users')->name('admin.users.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
                Route::post('/', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
                Route::put('/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('update');
                Route::delete('/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy');
            });

            // ATS - Admin Only
            Route::prefix('admin/ats')->name('admin.ats.')->group(function () {
                Route::get('/', [\App\Http\Controllers\AtsController::class, 'index'])->name('index');
                Route::post('/store', [\App\Http\Controllers\AtsController::class, 'store'])->name('store');
                Route::get('/{id}', [\App\Http\Controllers\AtsController::class, 'show'])->name('show');
                Route::post('/{id}/status', [\App\Http\Controllers\AtsController::class, 'updateStatus'])->name('status');
                Route::post('/{id}/schedule-interview', [\App\Http\Controllers\AtsController::class, 'scheduleInterview'])->name('schedule-interview');
                Route::get('/{id}/resume', [\App\Http\Controllers\AtsController::class, 'downloadResume'])->name('resume');
                Route::post('/{id}/upload-resume', [\App\Http\Controllers\AtsController::class, 'uploadResume'])->name('upload-resume');
                Route::post('/{id}/analyze', [\App\Http\Controllers\AtsController::class, 'analyzeResume'])->name('analyze');
                Route::delete('/{id}', [\App\Http\Controllers\AtsController::class, 'destroy'])->name('destroy');

                Route::post('/cv-document/{document}/analyze', [\App\Http\Controllers\AtsController::class, 'analyzeCvDocument'])->name('cv-document.analyze');

                // Jobs CRUD
                Route::get('/jobs/list', [\App\Http\Controllers\AtsController::class, 'jobsList'])->name('jobs.list');
                Route::post('/jobs/create', [\App\Http\Controllers\AtsController::class, 'createJob'])->name('jobs.create');
                Route::put('/jobs/{jobId}', [\App\Http\Controllers\AtsController::class, 'updateJob'])->name('jobs.update');
                Route::delete('/jobs/{jobId}', [\App\Http\Controllers\AtsController::class, 'deleteJob'])->name('jobs.delete');
            });

            // Candidates - Admin Only
            Route::get('/admin/candidates', [\App\Http\Controllers\CandidatesController::class, 'index'])->name('admin.candidates');

        }); // End of admin.session group temporarily for HR access

        Route::middleware(['role:admin|super-admin|hr'])->group(function () {
            // Attendance Management - Admin & HR
            Route::get('/admin/attendance', [HrDashboardController::class, 'attendanceManagement'])->name('admin.attendance.management');
            Route::get('/admin/attendance/report/{userId}', [HrDashboardController::class, 'monthlyReport'])->name('admin.attendance.monthly-report');
            Route::get('/admin/attendance/export/monthly', [HrDashboardController::class, 'exportMonthlyReport'])->name('admin.attendance.monthly-export');
            Route::post('/admin/attendance/trigger-monthly', [AttendanceAutomationController::class, 'manualTrigger'])
                ->name('admin.attendance.trigger-monthly');
            
            // Attendance CRUD operations
            Route::post('/admin/attendance/store', [HrDashboardController::class, 'storeAttendance'])->name('admin.attendance.store');
            Route::put('/admin/attendance/{id}', [HrDashboardController::class, 'updateAttendance'])->name('admin.attendance.update');
            Route::delete('/admin/attendance/{id}', [HrDashboardController::class, 'destroyAttendance'])->name('admin.attendance.destroy');
                
            // Shift Management
            Route::get('admin/shifts/assign', function () {
                return view('admin.shifts.assign');
            })->name('admin.shifts.assign');
            Route::resource('admin/shifts', ShiftController::class)->names([
                'index' => 'admin.shifts.index',
                'create' => 'admin.shifts.create',
                'store' => 'admin.shifts.store',
                'show' => 'admin.shifts.show',
                'edit' => 'admin.shifts.edit',
                'update' => 'admin.shifts.update',
                'destroy' => 'admin.shifts.destroy',
            ]);
            Route::post('/admin/users/{employee}/assign-shift', [ShiftController::class, 'assignToEmployee'])->name('admin.users.assign-shift');
        });

        Route::middleware(['admin.session'])->group(function () {
            
            // Work Locations Management - Admin Only
            Route::get('admin/work-locations', [\App\Http\Controllers\WorkLocationController::class, 'index'])->name('work-locations.index');



            // Reports Management - Admin Only
            Route::get('/admin/reports', [AdminReportsController::class, 'index'])->name('admin.reports.index');
            Route::get('/admin/reports/attendance/export', [AdminReportsController::class, 'exportAttendance'])
                ->name('admin.reports.attendance.export');
            Route::get('/admin/reports/attendance/print', [AdminReportsController::class, 'printAttendance'])
                ->name('admin.reports.attendance.print');

            // Task CRUD - Admin Only
            Route::get('/admin/tasks/create', [\App\Http\Controllers\TaskController::class, 'create'])->name('tasks.create');

            Route::post('/admin/tasks', [\App\Http\Controllers\TaskController::class, 'store'])->name('tasks.store');

            Route::get('/admin/tasks/{task}/edit', [\App\Http\Controllers\TaskController::class, 'edit'])->name('tasks.edit');

            Route::put('/admin/tasks/{task}', [\App\Http\Controllers\TaskController::class, 'update'])->name('tasks.update');
            Route::delete('/admin/tasks/{task}', [\App\Http\Controllers\TaskController::class, 'destroy'])->name('tasks.destroy');

            // Payroll Management - Admin Only
            Route::prefix('admin/payroll')->name('admin.payroll.')->group(function () {
                Route::get('/', fn () => redirect()->route('admin.payroll.salaries'))->name('index');
                // Employee Salaries Management
                Route::get('/salaries', [\App\Http\Controllers\PayrollController::class, 'salaries'])->name('salaries');
                Route::post('/salaries', [\App\Http\Controllers\PayrollController::class, 'storeSalary'])->name('salaries.store');
                Route::patch('/salaries/{id}', [\App\Http\Controllers\PayrollController::class, 'updateSalary'])->name('salaries.update');
                Route::delete('/salaries/{id}', [\App\Http\Controllers\PayrollController::class, 'deleteSalary'])->name('salaries.delete');

                // Financial Transactions
                Route::get('/transactions', [\App\Http\Controllers\PayrollController::class, 'transactions'])->name('transactions');
                Route::post('/transactions', [\App\Http\Controllers\PayrollController::class, 'storeTransaction'])->name('transactions.store');
                Route::patch('/transactions/{id}', [\App\Http\Controllers\PayrollController::class, 'updateTransaction'])->name('transactions.update');
                Route::delete('/transactions/{id}', [\App\Http\Controllers\PayrollController::class, 'deleteTransaction'])->name('transactions.delete');

                // Overtime Management
                Route::get('/overtime', [\App\Http\Controllers\PayrollController::class, 'overtime'])->name('overtime');
                Route::post('/overtime', [\App\Http\Controllers\PayrollController::class, 'storeOvertime'])->name('overtime.store');
                Route::patch('/overtime/{id}', [\App\Http\Controllers\PayrollController::class, 'updateOvertime'])->name('overtime.update');
                Route::post('/overtime/batch', [\App\Http\Controllers\PayrollController::class, 'storeBatchOvertime'])->name('overtime.batch');
                Route::delete('/overtime/{id}', [\App\Http\Controllers\PayrollController::class, 'deleteOvertime'])->name('overtime.delete');

                // Calculate Payroll
                Route::get('/calculate', [\App\Http\Controllers\PayrollController::class, 'calculate'])->name('calculate');
                Route::post('/calculate', [\App\Http\Controllers\PayrollAutomationController::class, 'triggerN8nCalculation'])->name('calculate.n8n');
                Route::post('/calculate-local', [\App\Http\Controllers\PayrollController::class, 'processCalculation'])->name('calculate.process');

                // Payroll Runs
                Route::get('/runs', [\App\Http\Controllers\PayrollController::class, 'runs'])->name('runs');
                Route::get('/runs/{id}', [\App\Http\Controllers\PayrollController::class, 'showRun'])->name('runs.show');
                Route::get('/runs/{id}/accounting-sheet', [\App\Http\Controllers\PayrollController::class, 'exportAccountingSheet'])->name('runs.accounting-sheet');
                Route::post('/runs/{id}/approve', [\App\Http\Controllers\PayrollController::class, 'approveRun'])->name('runs.approve');
                Route::post('/runs/{id}/send', [\App\Http\Controllers\PayrollController::class, 'sendPayslips'])->name('runs.send');
                Route::delete('/runs/{id}', [\App\Http\Controllers\PayrollController::class, 'deleteRun'])->name('runs.delete');
            });

            // Assets Management - Policy-based roles: admin, super-admin, hr, file_manager
            Route::prefix('admin/assets')->name('admin.assets.')->group(function () {
                Route::get('/', [\App\Http\Controllers\AssetController::class, 'index'])->middleware('can:viewAny,App\\Models\\Asset')->name('index');
                Route::post('/', [\App\Http\Controllers\AssetController::class, 'store'])->middleware('can:create,App\\Models\\Asset')->name('store');
                Route::get('/{asset}', [\App\Http\Controllers\AssetController::class, 'show'])->middleware('can:view,asset')->name('show');
                Route::get('/{asset}/edit', [\App\Http\Controllers\AssetController::class, 'edit'])->middleware('can:update,asset')->name('edit');
                Route::patch('/{asset}', [\App\Http\Controllers\AssetController::class, 'update'])->middleware('can:update,asset')->name('update');
                Route::delete('/{asset}', [\App\Http\Controllers\AssetController::class, 'destroy'])->middleware('can:delete,asset')->name('destroy');
                Route::post('/{asset}/assign', [\App\Http\Controllers\AssetController::class, 'assign'])->middleware('can:assign,asset')->name('assign');
                Route::post('/{asset}/unassign', [\App\Http\Controllers\AssetController::class, 'unassign'])->middleware('can:unassign,asset')->name('unassign');
            });

            // Onboarding & Offboarding - Admin/HR
            Route::prefix('admin/onboarding')->name('admin.onboarding.')->group(function () {
                Route::get('/', [\App\Http\Controllers\OnboardingController::class, 'index'])->name('index');
                Route::get('/templates-list', [\App\Http\Controllers\OnboardingController::class, 'templatesList'])->name('templates.list');
                Route::post('/templates', [\App\Http\Controllers\OnboardingController::class, 'storeTemplate'])->name('templates.store');
                Route::get('/templates/{template}', [\App\Http\Controllers\OnboardingController::class, 'showTemplate'])->name('templates.show');
                Route::patch('/templates/{template}', [\App\Http\Controllers\OnboardingController::class, 'updateTemplate'])->name('templates.update');
                Route::delete('/templates/{template}', [\App\Http\Controllers\OnboardingController::class, 'destroyTemplate'])->name('templates.destroy');
                Route::post('/assign', [\App\Http\Controllers\OnboardingController::class, 'assignOnboarding'])->name('assign');
                Route::get('/{onboarding}/tasks', [\App\Http\Controllers\OnboardingController::class, 'showTasks'])->name('tasks');
                Route::post('/tasks/{task}/toggle', [\App\Http\Controllers\OnboardingController::class, 'toggleTask'])->name('tasks.toggle');
                Route::post('/{onboarding}/complete', [\App\Http\Controllers\OnboardingController::class, 'completeOnboarding'])->name('complete');
                Route::post('/{onboarding}/cancel', [\App\Http\Controllers\OnboardingController::class, 'cancelOnboarding'])->name('cancel');
            });

            // Disciplinary Actions - Admin/HR
            Route::prefix('admin/disciplinary')->name('admin.disciplinary.')->group(function () {
                Route::get('/', [\App\Http\Controllers\DisciplinaryActionController::class, 'index'])->name('index');
                Route::post('/', [\App\Http\Controllers\DisciplinaryActionController::class, 'store'])->name('store');
                Route::get('/{action}', [\App\Http\Controllers\DisciplinaryActionController::class, 'show'])->name('show');
                Route::post('/{action}/acknowledge', [\App\Http\Controllers\DisciplinaryActionController::class, 'acknowledge'])->name('acknowledge');
                Route::delete('/{action}', [\App\Http\Controllers\DisciplinaryActionController::class, 'destroy'])->name('destroy');
            });

            // HR Letters - Admin/HR
            Route::prefix('admin/hr-letters')->name('admin.hr-letters.')->group(function () {
                Route::get('/', [\App\Http\Controllers\HrLetterController::class, 'index'])->name('index');
                Route::get('/create', [\App\Http\Controllers\HrLetterController::class, 'create'])->name('create');
                Route::post('/', [\App\Http\Controllers\HrLetterController::class, 'store'])->name('store');
                Route::get('/{hrLetter}', [\App\Http\Controllers\HrLetterController::class, 'show'])->name('show');
                Route::get('/{hrLetter}/edit', [\App\Http\Controllers\HrLetterController::class, 'edit'])->name('edit');
                Route::patch('/{hrLetter}', [\App\Http\Controllers\HrLetterController::class, 'update'])->name('update');
                Route::delete('/{hrLetter}', [\App\Http\Controllers\HrLetterController::class, 'destroy'])->name('destroy');
                Route::post('/{hrLetter}/issue', [\App\Http\Controllers\HrLetterController::class, 'issue'])->name('issue');
                Route::get('/{hrLetter}/download-pdf', [\App\Http\Controllers\HrLetterController::class, 'downloadPdf'])->name('download-pdf');
                Route::get('/{hrLetter}/preview-pdf', [\App\Http\Controllers\HrLetterController::class, 'previewPdf'])->name('preview-pdf');
            });

        });

        // HR Dashboard - Protected by HR session middleware
        Route::middleware(['hr.session'])->group(function () {
            Route::get('/hr', [HrDashboardController::class, 'index'])->name('dashboard.hr');

            // ATS - HR Only
            Route::prefix('hr/ats')->name('hr.ats.')->group(function () {
                Route::get('/', [\App\Http\Controllers\AtsController::class, 'index'])->name('index');
                Route::post('/store', [\App\Http\Controllers\AtsController::class, 'store'])->name('store');
                Route::get('/{id}', [\App\Http\Controllers\AtsController::class, 'show'])->name('show');
                Route::post('/{id}/status', [\App\Http\Controllers\AtsController::class, 'updateStatus'])->name('status');
                Route::post('/{id}/schedule-interview', [\App\Http\Controllers\AtsController::class, 'scheduleInterview'])->name('schedule-interview');
                Route::get('/{id}/resume', [\App\Http\Controllers\AtsController::class, 'downloadResume'])->name('resume');
                Route::post('/{id}/upload-resume', [\App\Http\Controllers\AtsController::class, 'uploadResume'])->name('upload-resume');
                Route::post('/{id}/analyze', [\App\Http\Controllers\AtsController::class, 'analyzeResume'])->name('analyze');
                Route::delete('/{id}', [\App\Http\Controllers\AtsController::class, 'destroy'])->name('destroy');

                Route::post('/cv-document/{document}/analyze', [\App\Http\Controllers\AtsController::class, 'analyzeCvDocument'])->name('cv-document.analyze');

                // Jobs CRUD
                Route::get('/jobs/list', [\App\Http\Controllers\AtsController::class, 'jobsList'])->name('jobs.list');
                Route::post('/jobs/create', [\App\Http\Controllers\AtsController::class, 'createJob'])->name('jobs.create');
                Route::put('/jobs/{jobId}', [\App\Http\Controllers\AtsController::class, 'updateJob'])->name('jobs.update');
                Route::delete('/jobs/{jobId}', [\App\Http\Controllers\AtsController::class, 'deleteJob'])->name('jobs.delete');
            });

            // Onboarding - HR Only (templates list for ATS)
            Route::prefix('hr/onboarding')->name('hr.onboarding.')->group(function () {
                Route::get('/templates-list', [\App\Http\Controllers\OnboardingController::class, 'templatesList'])->name('templates.list');
            });

            // Candidates - HR Only
            Route::get('/hr/candidates', [\App\Http\Controllers\CandidatesController::class, 'index'])->name('hr.candidates');

            // Employee Documents - HR Only
            Route::prefix('hr/documents')->name('hr.documents.')->group(function () {
                Route::get('/', [\App\Http\Controllers\EmployeeDocumentController::class, 'index'])->name('index');
                Route::post('/', [\App\Http\Controllers\EmployeeDocumentController::class, 'store'])->name('store');
                Route::get('/{document}', [\App\Http\Controllers\EmployeeDocumentController::class, 'show'])->name('show');
                Route::patch('/{document}', [\App\Http\Controllers\EmployeeDocumentController::class, 'update'])->name('update');
                Route::post('/{document}/approve', [\App\Http\Controllers\EmployeeDocumentController::class, 'approve'])->name('approve');
                Route::post('/{document}/reject', [\App\Http\Controllers\EmployeeDocumentController::class, 'reject'])->name('reject');
                Route::post('/{document}/access/grant', [\App\Http\Controllers\EmployeeDocumentController::class, 'grantAccess'])->name('access.grant');
                Route::post('/{document}/access/revoke', [\App\Http\Controllers\EmployeeDocumentController::class, 'revokeAccess'])->name('access.revoke');
                Route::get('/{document}/logs', [\App\Http\Controllers\EmployeeDocumentController::class, 'logs'])->name('logs');
                Route::get('/{document}/download', [\App\Http\Controllers\EmployeeDocumentController::class, 'download'])->name('download');
                Route::post('/{document}/analyze-resume', [\App\Http\Controllers\EmployeeDocumentController::class, 'analyzeResume'])->name('analyze-resume');
                Route::delete('/{document}', [\App\Http\Controllers\EmployeeDocumentController::class, 'destroy'])->name('destroy');
            });

            // Regular Documents Audit - HR Only
            Route::get('/hr/document-logs', [DocumentController::class, 'hrLogs'])->name('hr.document-logs');
            
            // Manage Regular Documents - HR Only
            Route::prefix('hr/regular-documents')->name('hr.regular-documents.')->group(function () {
                Route::patch('/{document}', [DocumentController::class, 'update'])->name('update');
                Route::post('/{document}/approve', [DocumentController::class, 'approve'])->name('approve');
                Route::post('/{document}/reject', [DocumentController::class, 'reject'])->name('reject');
                Route::post('/{document}/analyze-resume', [DocumentController::class, 'analyzeResume'])->name('analyze-resume');
                Route::get('/{document}/logs', [DocumentController::class, 'logs'])->name('logs');
                Route::delete('/{document}', [DocumentController::class, 'destroy'])->name('destroy');
                Route::get('/{document}', [DocumentController::class, 'show'])->name('show');
            });

            // Reports - HR Only
            Route::get('/reports', [PortalPageController::class, 'reports'])->name('dashboard.reports');
        });

        // Contact Messages - Admin & HR Only
        Route::middleware(['role:admin|super-admin|hr'])->prefix('contact-messages')->name('dashboard.contact-messages.')->group(function () {
            Route::get('/', [\App\Http\Controllers\ContactMessageController::class, 'index'])->name('index');
            Route::delete('/{contactMessage}', [\App\Http\Controllers\ContactMessageController::class, 'destroy'])->name('destroy');
        });

        // Jobs - Available to all authenticated users
        Route::view('/jobs', 'jobs.index')->name('dashboard.jobs');

        // Employee ATS - Employee Only
        Route::middleware(['employee.session'])->prefix('employee/ats')->name('employee.ats.')->group(function () {
            Route::get('/apply', [\App\Http\Controllers\EmployeeAtsController::class, 'showApplicationForm'])->name('apply');
            Route::post('/submit', [\App\Http\Controllers\EmployeeAtsController::class, 'submitApplication'])->name('submit');
            Route::get('/my-applications', [\App\Http\Controllers\EmployeeAtsController::class, 'myApplications'])->name('my-applications');
            Route::get('/status/{applicationId}', [\App\Http\Controllers\EmployeeAtsController::class, 'checkStatus'])->name('status');
        });

        // Chat
        Route::get('/chat', [\App\Http\Controllers\ChatController::class, 'index'])->name('dashboard.chat');
        Route::get('/chat/users', [\App\Http\Controllers\ChatController::class, 'getUsers'])->name('dashboard.chat.users');
        Route::get('/chat/messages/{user}', [\App\Http\Controllers\ChatController::class, 'getMessages'])->name('dashboard.chat.messages');
        Route::get('/chat/attachments/{message}', [\App\Http\Controllers\ChatController::class, 'showAttachment'])
            ->middleware('throttle:120,1')
            ->name('dashboard.chat.attachments.show');
        Route::post('/chat/send', [\App\Http\Controllers\ChatController::class, 'sendMessage'])
            ->middleware(['monitor.uploads', 'throttle:60,1'])
            ->name('dashboard.chat.send');
        Route::post('/chat/forward/{message}', [\App\Http\Controllers\ChatController::class, 'forwardMessage'])
            ->name('dashboard.chat.forward');
        Route::post('/chat/delete-for-me/{message}', [\App\Http\Controllers\ChatController::class, 'deleteForMe'])
            ->name('dashboard.chat.delete-for-me');
        Route::post('/chat/delete-for-everyone/{message}', [\App\Http\Controllers\ChatController::class, 'deleteForEveryone'])
            ->name('dashboard.chat.delete-for-everyone');
        Route::post('/chat/mark-read/{message}', [\App\Http\Controllers\ChatController::class, 'markAsRead'])->name('dashboard.chat.mark-read');
        Route::get('/chat/unread-count', [\App\Http\Controllers\ChatController::class, 'getUnreadCount'])->name('dashboard.chat.unread-count');

        // OCR - Upload and Extract
        Route::get('/ocr', [OcrController::class, 'index'])->name('dashboard.ocr');
        Route::post('/ocr/save', [OcrController::class, 'store'])->name('dashboard.ocr.save');
        Route::get('/ocr/history/{id}', [OcrController::class, 'show'])->name('dashboard.ocr.show');
        Route::get('/ocr/history-paginate', [OcrController::class, 'paginate'])->name('dashboard.ocr.paginate');
        Route::delete('/ocr/history/{id}', [OcrController::class, 'destroy'])->name('dashboard.ocr.destroy');

        // Attendance
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('dashboard.attendance');
        Route::get('/attendance/all', [AttendanceController::class, 'all'])->name('dashboard.attendance.all');
        Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('dashboard.attendance.checkin');
        Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('dashboard.attendance.checkout');
        Route::post('/attendance/cancel-checkout', [AttendanceController::class, 'cancelCheckOut'])->name('dashboard.attendance.cancel.checkout');
        Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('dashboard.attendance.history');
        Route::post('/attendance/leave-request', [AttendanceController::class, 'submitLeaveRequest'])->name('dashboard.attendance.leave.request');

        // HR & Admin attendance management
        Route::middleware(['role:admin|super-admin|hr'])->group(function () {
            Route::post('/attendance/manual-checkout', [AttendanceController::class, 'manualCheckOut'])->name('dashboard.attendance.manual.checkout');
            Route::post('/attendance/update-checkout', [AttendanceController::class, 'updateCheckOut'])->name('dashboard.attendance.update.checkout');
            Route::get('/attendance/last-activity', [AttendanceController::class, 'getLastActivity'])->name('dashboard.attendance.last.activity');

            // Leave management
            Route::get('/attendance/leave-requests', [AttendanceController::class, 'leaveRequests'])->name('admin.leave.requests');
            Route::post('/attendance/leave/approve/{id}', [AttendanceController::class, 'approveLeave'])->name('dashboard.attendance.leave.approve');
            Route::post('/attendance/leave/reject/{id}', [AttendanceController::class, 'rejectLeave'])->name('dashboard.attendance.leave.reject');
        });

        // Manager Team Management
        Route::prefix('team')->name('manager.team.')->group(function () {
            Route::get('/attendance', [\App\Http\Controllers\ManagerTeamController::class, 'attendance'])->name('attendance');
            Route::get('/attendance/report/{userId}', [\App\Http\Controllers\ManagerTeamController::class, 'monthlyReport'])->name('monthly-report');
            Route::get('/leaves', [\App\Http\Controllers\ManagerTeamController::class, 'leaveRequests'])->name('leaves');
            Route::post('/leave/{id}/approve', [\App\Http\Controllers\ManagerTeamController::class, 'approveLeave'])->name('leave.approve');
            Route::post('/leave/{id}/reject', [\App\Http\Controllers\ManagerTeamController::class, 'rejectLeave'])->name('leave.reject');
        });

        // Calendar
        Route::get('/calendar', [\App\Http\Controllers\CalendarController::class, 'index'])->name('dashboard.calendar');
        Route::post('/calendar', [\App\Http\Controllers\CalendarController::class, 'store'])->name('calendar.store');
        Route::patch('/calendar/{event}', [\App\Http\Controllers\CalendarController::class, 'update'])->name('calendar.update');
        Route::delete('/calendar/{event}', [\App\Http\Controllers\CalendarController::class, 'destroy'])->name('calendar.destroy');

        // Calendar Archive (HR/Admin only)
        Route::get('/calendar/archived', [\App\Http\Controllers\CalendarController::class, 'archived'])->name('calendar.archived');
        Route::post('/calendar/{event}/restore', [\App\Http\Controllers\CalendarController::class, 'restore'])->name('calendar.restore');
        Route::delete('/calendar/{event}/force', [\App\Http\Controllers\CalendarController::class, 'forceDelete'])->name('calendar.force-delete');

        // Settings
        Route::view('/settings', 'settings.index')->name('dashboard.settings');

        // File Manager
                Route::get('/file-manager', [DocumentFolderController::class, 'index'])->name('dashboard.file-manager');
                Route::post('/file-manager/execute', [DocumentFolderController::class, 'executeCode'])->name('dashboard.file-manager.execute');
                Route::post('/file-manager/upload', [DocumentFolderController::class, 'uploadDocument'])->name('dashboard.file-manager.upload');
                Route::post('/file-manager/create', [DocumentFolderController::class, 'createDocument'])->name('dashboard.file-manager.create');
                Route::get('/file-manager/{document}/details', [DocumentFolderController::class, 'showDocument'])->name('dashboard.file-manager.details');
                Route::get('/file-manager/{document}/preview', [DocumentFolderController::class, 'previewDocument'])->name('dashboard.file-manager.preview');
                Route::get('/file-manager/{document}/content', [DocumentFolderController::class, 'getDocumentContent'])->name('dashboard.file-manager.content');
                Route::post('/file-manager/{document}/save', [DocumentFolderController::class, 'saveDocumentContent'])->name('dashboard.file-manager.save');
                Route::patch('/file-manager/{document}/move', [DocumentFolderController::class, 'moveDocument'])->name('dashboard.file-manager.move');
                Route::get('/file-manager/{document}/access', [DocumentFolderController::class, 'getDocumentAccess'])->name('dashboard.file-manager.access');
                Route::post('/file-manager/{document}/access', [DocumentFolderController::class, 'updateDocumentAccess'])->name('dashboard.file-manager.access.update');
                Route::delete('/file-manager/{document}', [DocumentFolderController::class, 'destroyDocument'])->name('dashboard.file-manager.destroy');
                Route::get('/file-manager/{document}/download', [DocumentFolderController::class, 'downloadDocument'])->name('dashboard.file-manager.download');

                // Folders
                Route::post('/folders', [DocumentFolderController::class, 'store'])->name('dashboard.folders.store');
                Route::get('/folders/{folder}', [DocumentFolderController::class, 'show'])->name('dashboard.folders.show');
                Route::get('/folders/{folder}/details', [DocumentFolderController::class, 'show'])->name('dashboard.folders.details');
                Route::patch('/folders/{folder}', [DocumentFolderController::class, 'update'])->name('dashboard.folders.update');
                Route::patch('/folders/{folder}/move', [DocumentFolderController::class, 'moveFolder'])->name('dashboard.folders.move');
                Route::delete('/folders/{folder}', [DocumentFolderController::class, 'destroy'])->name('dashboard.folders.destroy');
                Route::get('/folders/{folder}/download', [DocumentFolderController::class, 'downloadFolder'])->name('dashboard.folders.download');
                Route::get('/folders/{folder}/access', [DocumentFolderController::class, 'getFolderAccess'])->name('dashboard.folders.access');
                Route::post('/folders/{folder}/access', [DocumentFolderController::class, 'updateFolderAccess'])->name('dashboard.folders.access.update');

        // User Search for Sharing (Needs to be accessible to admins too for calendar)
        Route::get('/users/search', [DocumentFolderController::class, 'searchUsers'])->name('dashboard.users.search');

        // Company Information
        Route::get('/company', [\App\Http\Controllers\CompanyController::class, 'index'])->name('dashboard.company');

        // Company Settings (HR Only)
        Route::middleware(['hr'])->group(function () {
            Route::get('/company/settings', [\App\Http\Controllers\CompanyController::class, 'settings'])->name('dashboard.company.settings');
            Route::patch('/company/settings', [\App\Http\Controllers\CompanyController::class, 'update'])->name('dashboard.company.update');
            Route::post('/company/regenerate-code', [\App\Http\Controllers\CompanyController::class, 'regenerateCode'])->name('dashboard.company.regenerate-code');
        });

        // Notifications
        Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/mark-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{notification}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');

        // Payroll - Employee Only
        Route::middleware(['employee.session'])->group(function () {
            Route::get('/payroll', [\App\Http\Controllers\PayrollController::class, 'myPayroll'])->name('payroll.index');
            Route::get('/payroll/{id}', [\App\Http\Controllers\PayrollController::class, 'viewPayslip'])->name('payroll.payslip');
        });
    });
});

require __DIR__.'/auth.php';


