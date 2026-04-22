<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Attendance Insight</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f8fafc; color:#1f2937; margin:0; padding:24px;">
    <div style="max-width:680px; margin:0 auto; background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; overflow:hidden;">
        <div style="background:#0f766e; color:#ffffff; padding:16px 20px;">
            <h2 style="margin:0; font-size:20px;">Monthly Attendance Report</h2>
            <p style="margin:6px 0 0; opacity:.9;"><?php echo e($payload['month_label'] ?? $payload['month']); ?></p>
        </div>

        <div style="padding:20px;">
            <p style="margin:0 0 12px;">Hello <?php echo e($payload['employee_name']); ?>,</p>
            <p style="margin:0 0 16px;">Here is your monthly attendance summary and performance insight.</p>

            <table style="width:100%; border-collapse:collapse; margin-bottom:16px;">
                <tr>
                    <td style="padding:8px; border:1px solid #e5e7eb;">Attendance rate</td>
                    <td style="padding:8px; border:1px solid #e5e7eb; font-weight:700;"><?php echo e($payload['attendance_rate']); ?>%</td>
                </tr>
                <tr>
                    <td style="padding:8px; border:1px solid #e5e7eb;">Efficiency score</td>
                    <td style="padding:8px; border:1px solid #e5e7eb; font-weight:700;"><?php echo e($payload['efficiency_score']); ?>/100</td>
                </tr>
                <tr>
                    <td style="padding:8px; border:1px solid #e5e7eb;">Performance status</td>
                    <td style="padding:8px; border:1px solid #e5e7eb; font-weight:700;"><?php echo e($payload['performance_status']); ?></td>
                </tr>
                <tr>
                    <td style="padding:8px; border:1px solid #e5e7eb;">Present days</td>
                    <td style="padding:8px; border:1px solid #e5e7eb; font-weight:700;"><?php echo e($payload['present_days']); ?></td>
                </tr>
                <tr>
                    <td style="padding:8px; border:1px solid #e5e7eb;">Late days</td>
                    <td style="padding:8px; border:1px solid #e5e7eb; font-weight:700;"><?php echo e($payload['late_days']); ?></td>
                </tr>
                <tr>
                    <td style="padding:8px; border:1px solid #e5e7eb;">Absent days</td>
                    <td style="padding:8px; border:1px solid #e5e7eb; font-weight:700;"><?php echo e($payload['absent_days']); ?></td>
                </tr>
            </table>

            <div style="background:#f1f5f9; border-radius:10px; padding:12px;">
                <p style="margin:0 0 8px; font-weight:700;">Recommendation</p>
                <p style="margin:0;"><?php echo e($payload['recommendation']); ?></p>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/emails/monthly-attendance-insight.blade.php ENDPATH**/ ?>