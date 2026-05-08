<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Monthly Attendance Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { margin: 0 0 8px; font-size: 22px; }
        .meta { margin-bottom: 16px; }
        .meta p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; font-weight: bold; }
        .section-title { margin: 14px 0 8px; font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Monthly Attendance Report</h1>
    <div class="meta">
        <p><strong>Month:</strong> <?php echo e($reportData['month_label']); ?> (<?php echo e($reportData['month']); ?>)</p>
        <p><strong>Company ID:</strong> <?php echo e($reportData['company_id']); ?></p>
        <p><strong>Working Days:</strong> <?php echo e($reportData['working_days']); ?></p>
        <p><strong>Active Employees:</strong> <?php echo e($reportData['employees_count']); ?></p>
        <p><strong>Generated At:</strong> <?php echo e(now()->format('Y-m-d H:i:s')); ?></p>
    </div>

    <div class="section-title">Employee Summary</div>
    <table>
        <thead>
            <tr>
                <th>Employee</th>
                <th>Job Title</th>
                <th>Present Days</th>
                <th>Late Days</th>
                <th>Absent Days</th>
                <th>Working Days</th>
                <th>Total Hours</th>
                <th>Attendance %</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $reportData['employees']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <tr>
                    <td><?php echo e($employee['name']); ?></td>
                    <td><?php echo e($employee['job_title']); ?></td>
                    <td><?php echo e($employee['present_days']); ?></td>
                    <td><?php echo e($employee['late_days']); ?></td>
                    <td><?php echo e($employee['absent_days']); ?></td>
                    <td><?php echo e($employee['working_days']); ?></td>
                    <td><?php echo e(number_format((float) $employee['total_hours'], 2)); ?></td>
                    <td><?php echo e($employee['attendance_percentage']); ?>%</td>
                </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr>
                    <td colspan="8">No employee records.</td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <div class="section-title">Attendance Details</div>
    <table>
        <thead>
            <tr>
                <th>Employee</th>
                <th>Date</th>
                <th>Status</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Total Hours</th>
                <th>Late Minutes</th>
                <th>Early Leave</th>
                <th>Overtime</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $reportData['details']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <tr>
                    <td><?php echo e($row['employee_name']); ?></td>
                    <td><?php echo e($row['date']); ?></td>
                    <td><?php echo e($row['status']); ?></td>
                    <td><?php echo e($row['check_in_time'] ?? '-'); ?></td>
                    <td><?php echo e($row['check_out_time'] ?? '-'); ?></td>
                    <td><?php echo e($row['total_hours'] !== null ? number_format((float) $row['total_hours'], 2) : '-'); ?></td>
                    <td><?php echo e($row['late_minutes']); ?></td>
                    <td><?php echo e($row['early_leave_minutes']); ?></td>
                    <td><?php echo e($row['overtime_hours'] !== null ? number_format((float) $row['overtime_hours'], 2) : '-'); ?></td>
                </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr>
                    <td colspan="9">No attendance details for this month.</td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/exports/monthly-attendance-report-pdf.blade.php ENDPATH**/ ?>