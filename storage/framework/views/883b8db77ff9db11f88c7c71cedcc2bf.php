<?php $__env->startSection('title', __('payroll.my_salary')); ?>
<?php $__env->startSection('page_title', __('payroll.my_salary')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .payroll-shell {
        display: grid;
        gap: 1.5rem;
    }

    .payroll-hero {
        position: relative;
        overflow: hidden;
        border-radius: 2rem;
        padding: 1.25rem;
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.18), transparent 26rem),
            linear-gradient(135deg, #0a6270 0%, #0f8c9d 55%, #0c4f61 100%);
        color: #fff;
        box-shadow: 0 24px 60px rgba(10, 98, 112, 0.22);
    }

    .payroll-hero::after {
        content: '';
        position: absolute;
        inset-inline-end: -4rem;
        inset-block-end: -5rem;
        width: 14rem;
        height: 14rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }

    .payroll-hero-grid,
    .payroll-content-grid {
        display: grid;
        gap: 1.25rem;
    }

    .payroll-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.9rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.16);
        font-size: 0.82rem;
        font-weight: 700;
    }

    .payroll-stats-grid,
    .payroll-summary-grid,
    .payroll-history-grid {
        display: grid;
        gap: 1rem;
    }

    .payroll-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .payroll-summary-grid {
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    }

    .payroll-history-grid {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    }

    .payroll-stat-card,
    .payroll-panel,
    .payroll-card,
    .payroll-history-card,
    .payroll-empty-state {
        border-radius: 1.5rem;
    }

    .payroll-stat-card {
        padding: 1rem;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
    }

    .payroll-panel,
    .payroll-card,
    .payroll-history-card,
    .payroll-empty-state {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
    }

    .payroll-panel {
        padding: 1.25rem;
        color: #0f172a;
    }

    .payroll-card {
        padding: 1.25rem;
    }

    .payroll-history-card {
        display: block;
        padding: 1.1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .payroll-history-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 22px 40px rgba(10, 98, 112, 0.14);
        border-color: rgba(15, 140, 157, 0.3);
    }

    .payroll-line,
    .payroll-kv {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.8rem 0;
        flex-wrap: wrap;
    }

    .payroll-line + .payroll-line,
    .payroll-kv + .payroll-kv {
        border-top: 1px solid #e2e8f0;
    }

    .payroll-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        border-radius: 1rem;
        padding: 0.95rem 1rem;
        margin-top: 1rem;
    }

    .payroll-total.is-positive {
        background: linear-gradient(135deg, rgba(22, 163, 74, 0.08), rgba(34, 197, 94, 0.15));
    }

    .payroll-total.is-neutral {
        background: linear-gradient(135deg, rgba(10, 98, 112, 0.08), rgba(15, 140, 157, 0.15));
    }

    .payroll-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.35rem 0.7rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .payroll-status.is-sent {
        background: #dcfce7;
        color: #166534;
    }

    .payroll-status.is-viewed {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .payroll-status.is-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .payroll-empty-state {
        padding: 2rem 1.25rem;
        text-align: center;
    }

    .payroll-quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1.25rem;
    }

    .payroll-quick-actions a {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1rem;
        border-radius: 1rem;
        font-weight: 700;
        text-decoration: none;
    }

    .payroll-quick-actions .is-primary {
        background: #ffffff;
        color: #0a6270;
    }

    .payroll-quick-actions .is-secondary {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    @media (min-width: 768px) {
        .payroll-hero {
            padding: 1.75rem;
        }

        .payroll-card,
        .payroll-panel {
            padding: 1.5rem;
        }

        .payroll-history-card {
            padding: 1.25rem;
        }
    }

    @media (min-width: 1024px) {
        .payroll-hero-grid {
            grid-template-columns: minmax(0, 1.7fr) minmax(320px, 0.95fr);
            align-items: stretch;
        }

        .payroll-content-grid {
            grid-template-columns: minmax(0, 1.4fr) minmax(300px, 0.9fr);
            align-items: start;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $basicSalary = (float) ($displayData->basic_salary ?? 0);
        $totalAllowances = (float) ($displayData->total_allowances ?? 0);
        $totalDeductions = (float) ($displayData->total_deductions ?? 0);
        $incomeTax = (float) ($displayData->income_tax ?? 0);
        $socialInsurance = (float) ($displayData->social_insurance ?? 0);
        $grossSalary = (float) ($displayData->gross_salary ?? ($basicSalary + $totalAllowances));
        $netSalary = (float) ($displayData->net_salary ?? max($grossSalary - $incomeTax - $socialInsurance - $totalDeductions, 0));
        $combinedDeductions = $totalDeductions + $incomeTax + $socialInsurance;
        $currency = $salary?->currency ?? 'EGP';
        $paymentMethodKey = $salary?->payment_method ? 'payroll.' . $salary->payment_method : null;
        $paymentMethodLabel = $paymentMethodKey && \Illuminate\Support\Facades\Lang::has($paymentMethodKey)
            ? __($paymentMethodKey)
            : ($salary?->payment_method ? ucfirst(str_replace('_', ' ', $salary->payment_method)) : '--');
        $latestPeriod = $latestPayslip?->payrollRun?->period ?? '--';
        $latestPaymentDate = $latestPayslip?->payrollRun?->payment_date?->format('d M Y') ?? '--';
        $effectiveDate = $salary?->effective_date?->format('d M Y') ?? '--';
        $historyCount = $payslips->total();
        $allowancesBreakdown = $latestPayslip?->allowances_breakdown ?? null;
        $deductionsBreakdown = $latestPayslip?->deductions_breakdown ?? null;
    ?>

    <div class="payroll-shell">
        <section class="payroll-hero">
            <div class="payroll-hero-grid">
                <div class="space-y-6">
                    <div class="space-y-3">
                        <span class="payroll-badge">
                            <i class="fa-solid fa-wallet"></i>
                            <?php echo e($latestPayslip ? __('payroll.latest_payslip') : ($displayData ? __('payroll.current_salary') : __('payroll.my_salary'))); ?>

                        </span>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($displayData): ?>
                            <div class="flex flex-wrap items-end gap-3">
                                <div>
                                    <p class="text-sm font-medium text-white/75"><?php echo e(__('payroll.net_salary')); ?></p>
                                    <h2 class="text-3xl font-black sm:text-4xl lg:text-5xl">
                                        <?php echo e(number_format($netSalary, 2)); ?>

                                        <span class="text-lg font-semibold text-white/70 sm:text-xl"><?php echo e($currency); ?></span>
                                    </h2>
                                </div>
                            </div>
                            <p class="max-w-2xl text-sm text-white/75 sm:text-base">
                                <?php echo e($latestPayslip ? __('payroll.period') . ': ' . $latestPeriod : __('payroll.current_salary')); ?>

                            </p>
                        <?php else: ?>
                            <div class="space-y-2">
                                <h2 class="text-3xl font-black sm:text-4xl"><?php echo e(__('payroll.no_salary')); ?></h2>
                                <p class="max-w-2xl text-sm text-white/75 sm:text-base"><?php echo e(__('payroll.no_payslips')); ?></p>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="payroll-stats-grid">
                        <div class="payroll-stat-card">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/65"><?php echo e(__('payroll.basic_salary')); ?></p>
                            <p class="mt-2 text-xl font-bold sm:text-2xl"><?php echo e(number_format($basicSalary, 2)); ?></p>
                        </div>
                        <div class="payroll-stat-card">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/65"><?php echo e(__('payroll.gross_salary')); ?></p>
                            <p class="mt-2 text-xl font-bold sm:text-2xl"><?php echo e(number_format($grossSalary, 2)); ?></p>
                        </div>
                        <div class="payroll-stat-card">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/65"><?php echo e(__('payroll.salary_history')); ?></p>
                            <p class="mt-2 text-xl font-bold sm:text-2xl"><?php echo e($historyCount); ?></p>
                        </div>
                        <div class="payroll-stat-card">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/65"><?php echo e(__('payroll.payment_method')); ?></p>
                            <p class="mt-2 text-base font-bold sm:text-lg"><?php echo e($paymentMethodLabel); ?></p>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestPayslip): ?>
                        <div class="payroll-quick-actions">
                            <a href="<?php echo e(route('payroll.payslip', $latestPayslip->id)); ?>" class="is-primary">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                                <?php echo e(__('payroll.view_payslip')); ?>

                            </a>
                            <a href="<?php echo e(route('payroll.payslip', $latestPayslip->id)); ?>" class="is-secondary">
                                <i class="fa-solid fa-download"></i>
                                <?php echo e(__('payroll.download_pdf')); ?>

                            </a>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="payroll-panel">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-500"><?php echo e(__('payroll.my_salary')); ?></p>
                            <h3 class="text-2xl font-black text-slate-900"><?php echo e($latestPayslip ? __('payroll.latest_payslip') : __('payroll.current_salary')); ?></h3>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                            <i class="fa-solid fa-money-bill-wave text-2xl"></i>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="payroll-kv">
                            <span class="text-sm text-slate-500"><?php echo e(__('payroll.period')); ?></span>
                            <span class="font-semibold text-slate-900"><?php echo e($latestPeriod); ?></span>
                        </div>
                        <div class="payroll-kv">
                            <span class="text-sm text-slate-500"><?php echo e(__('payroll.payment_date')); ?></span>
                            <span class="font-semibold text-slate-900"><?php echo e($latestPaymentDate); ?></span>
                        </div>
                        <div class="payroll-kv">
                            <span class="text-sm text-slate-500"><?php echo e(__('payroll.payment_method')); ?></span>
                            <span class="font-semibold text-slate-900"><?php echo e($paymentMethodLabel); ?></span>
                        </div>
                        <div class="payroll-kv">
                            <span class="text-sm text-slate-500"><?php echo e(__('payroll.effective_date')); ?></span>
                            <span class="font-semibold text-slate-900"><?php echo e($effectiveDate); ?></span>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestPayslip): ?>
                        <?php
                            $statusLabel = match ($latestPayslip->status) {
                                'sent' => __('payroll.sent'),
                                'viewed' => __('payroll.viewed'),
                                default => __('payroll.pending'),
                            };
                            $statusClass = match ($latestPayslip->status) {
                                'sent' => 'is-sent',
                                'viewed' => 'is-viewed',
                                default => 'is-pending',
                            };
                        ?>
                        <div class="mt-6 flex items-center justify-between gap-3 rounded-2xl bg-slate-50 px-4 py-3">
                            <span class="text-sm font-medium text-slate-500"><?php echo e(__('payroll.status')); ?></span>
                            <span class="payroll-status <?php echo e($statusClass); ?>"><?php echo e($statusLabel); ?></span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </section>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($displayData): ?>
            <div class="payroll-content-grid">
                <section class="payroll-card">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-500"><?php echo e(__('payroll.salary_breakdown')); ?></p>
                            <h3 class="text-2xl font-black text-slate-900"><?php echo e(__('payroll.my_salary')); ?></h3>
                        </div>
                        <div class="payroll-summary-grid w-full lg:w-auto lg:min-w-[320px]">
                            <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500"><?php echo e(__('payroll.allowances')); ?></p>
                                <p class="mt-1 text-lg font-bold text-emerald-600">+<?php echo e(number_format($totalAllowances, 2)); ?></p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500"><?php echo e(__('payroll.deductions')); ?></p>
                                <p class="mt-1 text-lg font-bold text-rose-600">-<?php echo e(number_format($combinedDeductions, 2)); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-6 xl:grid-cols-2">
                        <div class="rounded-3xl border border-emerald-100 bg-emerald-50/50 p-5">
                            <h4 class="flex items-center gap-2 text-lg font-bold text-slate-900">
                                <i class="fa-solid fa-arrow-trend-up text-emerald-600"></i>
                                <?php echo e(__('payroll.earnings')); ?>

                            </h4>

                            <div class="mt-4">
                                <div class="payroll-line">
                                    <span class="text-slate-600"><?php echo e(__('payroll.basic_salary')); ?></span>
                                    <span class="font-semibold text-slate-900"><?php echo e(number_format($basicSalary, 2)); ?></span>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestPayslip && $allowancesBreakdown): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($allowancesBreakdown['base_allowances'] ?? 0) > 0): ?>
                                        <div class="payroll-line">
                                            <span class="text-slate-600"><?php echo e(__('payroll.base_allowances')); ?></span>
                                            <span class="font-semibold text-emerald-600"><?php echo e(number_format((float) $allowancesBreakdown['base_allowances'], 2)); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($allowancesBreakdown['overtime'] ?? 0) > 0): ?>
                                        <div class="payroll-line">
                                            <span class="text-slate-600">
                                                <?php echo e(__('payroll.overtime')); ?>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestPayslip->overtime_hours): ?>
                                                    <span class="text-xs text-slate-400">(<?php echo e($latestPayslip->overtime_hours); ?> <?php echo e(__('payroll.hours')); ?>)</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </span>
                                            <span class="font-semibold text-amber-600"><?php echo e(number_format((float) $allowancesBreakdown['overtime'], 2)); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($allowancesBreakdown['additional'] ?? 0) > 0): ?>
                                        <div class="payroll-line">
                                            <span class="text-slate-600"><?php echo e(__('payroll.additional_income')); ?></span>
                                            <span class="font-semibold text-emerald-600"><?php echo e(number_format((float) $allowancesBreakdown['additional'], 2)); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    <div class="payroll-line">
                                        <span class="text-slate-600"><?php echo e(__('payroll.allowances')); ?></span>
                                        <span class="font-semibold text-emerald-600"><?php echo e(number_format($totalAllowances, 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="payroll-total is-positive">
                                <span class="font-bold text-slate-900"><?php echo e(__('payroll.gross_salary')); ?></span>
                                <span class="text-lg font-black text-emerald-700"><?php echo e(number_format($grossSalary, 2)); ?></span>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-rose-100 bg-rose-50/50 p-5">
                            <h4 class="flex items-center gap-2 text-lg font-bold text-slate-900">
                                <i class="fa-solid fa-arrow-trend-down text-rose-600"></i>
                                <?php echo e(__('payroll.taxes_and_deductions')); ?>

                            </h4>

                            <div class="mt-4">
                                <div class="payroll-line">
                                    <span class="text-slate-600"><?php echo e(__('payroll.income_tax')); ?></span>
                                    <span class="font-semibold text-rose-600"><?php echo e(number_format($incomeTax, 2)); ?></span>
                                </div>
                                <div class="payroll-line">
                                    <span class="text-slate-600"><?php echo e(__('payroll.social_insurance')); ?></span>
                                    <span class="font-semibold text-rose-600"><?php echo e(number_format($socialInsurance, 2)); ?></span>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestPayslip && $deductionsBreakdown): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($deductionsBreakdown['base_deductions'] ?? 0) > 0): ?>
                                        <div class="payroll-line">
                                            <span class="text-slate-600"><?php echo e(__('payroll.base_deductions')); ?></span>
                                            <span class="font-semibold text-rose-600"><?php echo e(number_format((float) $deductionsBreakdown['base_deductions'], 2)); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($deductionsBreakdown['late'] ?? 0) > 0): ?>
                                        <div class="payroll-line">
                                            <span class="text-slate-600"><?php echo e(__('payroll.late_deduction')); ?></span>
                                            <span class="font-semibold text-amber-600"><?php echo e(number_format((float) $deductionsBreakdown['late'], 2)); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($deductionsBreakdown['absent'] ?? 0) > 0): ?>
                                        <div class="payroll-line">
                                            <span class="text-slate-600"><?php echo e(__('payroll.absent_deduction')); ?></span>
                                            <span class="font-semibold text-rose-600"><?php echo e(number_format((float) $deductionsBreakdown['absent'], 2)); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($deductionsBreakdown['additional'] ?? 0) > 0): ?>
                                        <div class="payroll-line">
                                            <span class="text-slate-600"><?php echo e(__('payroll.additional')); ?></span>
                                            <span class="font-semibold text-rose-600"><?php echo e(number_format((float) $deductionsBreakdown['additional'], 2)); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    <div class="payroll-line">
                                        <span class="text-slate-600"><?php echo e(__('payroll.deductions')); ?></span>
                                        <span class="font-semibold text-rose-600"><?php echo e(number_format($totalDeductions, 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="payroll-total is-neutral">
                                <span class="font-bold text-slate-900"><?php echo e(__('payroll.net_salary')); ?></span>
                                <span class="text-lg font-black text-teal-700"><?php echo e(number_format($netSalary, 2)); ?></span>
                            </div>
                        </div>
                    </div>
                </section>

                <aside class="space-y-6">
                    <section class="payroll-card">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                                <i class="fa-solid fa-chart-pie text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500"><?php echo e(__('payroll.salary_history')); ?></p>
                                <h3 class="text-xl font-black text-slate-900"><?php echo e(__('payroll.my_salary')); ?></h3>
                            </div>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-sm text-slate-500"><?php echo e(__('payroll.net_salary')); ?></p>
                                <p class="mt-1 text-2xl font-black text-slate-900"><?php echo e(number_format($netSalary, 2)); ?></p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-sm text-slate-500"><?php echo e(__('payroll.salary_history')); ?></p>
                                <p class="mt-1 text-2xl font-black text-slate-900"><?php echo e($historyCount); ?></p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-sm text-slate-500"><?php echo e(__('payroll.period')); ?></p>
                                <p class="mt-1 text-lg font-bold text-slate-900"><?php echo e($latestPeriod); ?></p>
                            </div>
                        </div>
                    </section>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestPayslip): ?>
                        <section class="payroll-card">
                            <h3 class="text-lg font-black text-slate-900"><?php echo e(__('payroll.payslip')); ?></h3>
                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-blue-50 p-4 text-center">
                                    <p class="text-sm font-medium text-blue-700"><?php echo e(__('payroll.working_days')); ?></p>
                                    <p class="mt-2 text-2xl font-black text-blue-900"><?php echo e($latestPayslip->working_days); ?></p>
                                </div>
                                <div class="rounded-2xl bg-red-50 p-4 text-center">
                                    <p class="text-sm font-medium text-red-700"><?php echo e(__('payroll.absent_days')); ?></p>
                                    <p class="mt-2 text-2xl font-black text-red-900"><?php echo e($latestPayslip->absent_days); ?></p>
                                </div>
                                <div class="rounded-2xl bg-amber-50 p-4 text-center">
                                    <p class="text-sm font-medium text-amber-700"><?php echo e(__('payroll.late_days')); ?></p>
                                    <p class="mt-2 text-2xl font-black text-amber-900"><?php echo e($latestPayslip->late_days); ?></p>
                                </div>
                                <div class="rounded-2xl bg-emerald-50 p-4 text-center">
                                    <p class="text-sm font-medium text-emerald-700"><?php echo e(__('payroll.overtime_hours')); ?></p>
                                    <p class="mt-2 text-2xl font-black text-emerald-900"><?php echo e($latestPayslip->overtime_hours); ?></p>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </aside>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <section class="payroll-card">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500"><?php echo e(__('payroll.salary_history')); ?></p>
                    <h3 class="text-2xl font-black text-slate-900"><?php echo e(__('payroll.salary_history')); ?></h3>
                </div>
                <div class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600">
                    <?php echo e($historyCount); ?> <?php echo e(__('payroll.results')); ?>

                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payslips->count() > 0): ?>
                <div class="mt-6 payroll-history-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $payslips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payslip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $statusLabel = match ($payslip->status) {
                                'sent' => __('payroll.sent'),
                                'viewed' => __('payroll.viewed'),
                                default => __('payroll.pending'),
                            };
                            $statusClass = match ($payslip->status) {
                                'sent' => 'is-sent',
                                'viewed' => 'is-viewed',
                                default => 'is-pending',
                            };
                        ?>

                        <a href="<?php echo e(route('payroll.payslip', $payslip->id)); ?>" class="payroll-history-card">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400"><?php echo e($payslip->payrollRun->period); ?></p>
                                    <h4 class="mt-2 text-2xl font-black text-slate-900"><?php echo e(number_format((float) $payslip->net_salary, 2)); ?></h4>
                                </div>
                                <span class="payroll-status <?php echo e($statusClass); ?>"><?php echo e($statusLabel); ?></span>
                            </div>

                            <div class="mt-5 space-y-3 text-sm text-slate-600">
                                <div class="flex items-center justify-between gap-3">
                                    <span><?php echo e(__('payroll.gross_salary')); ?></span>
                                    <span class="font-semibold text-slate-900"><?php echo e(number_format((float) $payslip->gross_salary, 2)); ?></span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span><?php echo e(__('payroll.deductions')); ?></span>
                                    <span class="font-semibold text-rose-600">
                                        <?php echo e(number_format((float) (($payslip->total_deductions ?? 0) + ($payslip->income_tax ?? 0) + ($payslip->social_insurance ?? 0)), 2)); ?>

                                    </span>
                                </div>
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-200 pt-4 text-sm">
                                <span class="text-slate-500"><?php echo e($payslip->created_at->format('d M Y')); ?></span>
                                <span class="font-semibold text-teal-700">
                                    <?php echo e(__('payroll.view_payslip')); ?>

                                    <i class="fa-solid fa-arrow-left mr-2"></i>
                                </span>
                            </div>
                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <div class="mt-6">
                    <?php echo e($payslips->links()); ?>

                </div>
            <?php else: ?>
                <div class="mt-6 payroll-empty-state">
                    <i class="fa-solid fa-file-invoice-dollar mb-4 text-5xl text-slate-300"></i>
                    <p class="text-lg font-bold text-slate-700"><?php echo e(__('payroll.no_payslips')); ?></p>
                    <p class="mt-2 text-sm text-slate-500"><?php echo e($displayData ? __('payroll.current_salary') : __('payroll.no_salary')); ?></p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/payroll/index.blade.php ENDPATH**/ ?>