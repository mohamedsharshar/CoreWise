@php
    $monthLabel = $payload['month_label'] ?? ($payload['month'] ?? '');
    $employeeName = $payload['employee_name'] ?? 'Employee';
    $attendanceRate = isset($payload['attendance_rate']) && is_numeric($payload['attendance_rate'])
        ? rtrim(rtrim(number_format((float) $payload['attendance_rate'], 1, '.', ''), '0'), '.')
        : ($payload['attendance_rate'] ?? '0');
    $efficiencyScore = isset($payload['efficiency_score']) && is_numeric($payload['efficiency_score'])
        ? (string) round((float) $payload['efficiency_score'])
        : ($payload['efficiency_score'] ?? '0');
    $performanceStatus = (string) ($payload['performance_status'] ?? '-');
    $recommendation = (string) ($payload['recommendation'] ?? '-');
    $isArabicRecommendation = preg_match('/[\x{0600}-\x{06FF}]/u', $recommendation) === 1;
    $recommendationDir = $isArabicRecommendation ? 'rtl' : 'ltr';
    $recommendationAlign = $isArabicRecommendation ? 'right' : 'left';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Attendance Insight</title>
</head>
<body style="margin:0; padding:34px 16px; background:#eceef1; color:#1f2937; font-family:'Segoe UI', Tahoma, Arial, sans-serif;">
    <div style="max-width:680px; margin:0 auto; background:#ffffff; border:1px solid #d4d8df; border-radius:12px; overflow:hidden;">
        <div style="background:#137d75; color:#ffffff; padding:18px 22px 16px;">
            <h2 style="margin:0; font-size:40px; line-height:1.1; font-family:Georgia, 'Times New Roman', serif; font-weight:700;">Monthly Attendance Report</h2>
            <p style="margin:8px 0 0; font-size:14px; line-height:1.2; color:#dbf1ee;">{{ $monthLabel }}</p>
        </div>

        <div style="padding:22px 20px 18px;">
            <p style="margin:0 0 12px; font-size:16px; line-height:1.35; color:#1f2937;">Hello {{ $employeeName }},</p>
            <p style="margin:0 0 16px; font-size:16px; line-height:1.45; color:#2c3748;">Here is your monthly attendance summary and performance insight.</p>

            <table role="presentation" cellpadding="0" cellspacing="0" style="width:100%; border-collapse:collapse; border:1px solid #cdd4de; margin-bottom:18px; font-size:15px; color:#1f2937;">
                <tr>
                    <td style="padding:8px 10px; border:1px solid #cdd4de; width:64%;">Attendance rate</td>
                    <td style="padding:8px 10px; border:1px solid #cdd4de; width:36%; font-weight:700;">{{ $attendanceRate }}%</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px; border:1px solid #cdd4de;">Efficiency score</td>
                    <td style="padding:8px 10px; border:1px solid #cdd4de; font-weight:700;">{{ $efficiencyScore }}/100</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px; border:1px solid #cdd4de;">Performance status</td>
                    <td style="padding:8px 10px; border:1px solid #cdd4de; font-weight:700;">{{ $performanceStatus }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px; border:1px solid #cdd4de;">Present days</td>
                    <td style="padding:8px 10px; border:1px solid #cdd4de; font-weight:700;">{{ $payload['present_days'] ?? 0 }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px; border:1px solid #cdd4de;">Late days</td>
                    <td style="padding:8px 10px; border:1px solid #cdd4de; font-weight:700;">{{ $payload['late_days'] ?? 0 }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px; border:1px solid #cdd4de;">Absent days</td>
                    <td style="padding:8px 10px; border:1px solid #cdd4de; font-weight:700;">{{ $payload['absent_days'] ?? 0 }}</td>
                </tr>
            </table>

            <div style="background:#ecf0f5; border-radius:10px; padding:14px 14px 12px;">
                <p style="margin:0 0 8px; font-size:16px; line-height:1.2; font-weight:700; color:#1f2937;">Recommendation</p>
                <p dir="{{ $recommendationDir }}" style="margin:0; font-size:13px; line-height:1.45; color:#2f3a4a; text-align:{{ $recommendationAlign }};">{{ $recommendation }}</p>
            </div>
        </div>
    </div>
</body>
</html>
