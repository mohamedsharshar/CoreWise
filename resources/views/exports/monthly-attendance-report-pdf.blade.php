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
        <p><strong>Month:</strong> {{ $reportData['month_label'] }} ({{ $reportData['month'] }})</p>
        <p><strong>Company ID:</strong> {{ $reportData['company_id'] }}</p>
        <p><strong>Working Days:</strong> {{ $reportData['working_days'] }}</p>
        <p><strong>Active Employees:</strong> {{ $reportData['employees_count'] }}</p>
        <p><strong>Generated At:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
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
            @forelse($reportData['employees'] as $employee)
                <tr>
                    <td>{{ $employee['name'] }}</td>
                    <td>{{ $employee['job_title'] }}</td>
                    <td>{{ $employee['present_days'] }}</td>
                    <td>{{ $employee['late_days'] }}</td>
                    <td>{{ $employee['absent_days'] }}</td>
                    <td>{{ $employee['working_days'] }}</td>
                    <td>{{ number_format((float) $employee['total_hours'], 2) }}</td>
                    <td>{{ $employee['attendance_percentage'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No employee records.</td>
                </tr>
            @endforelse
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
            @forelse($reportData['details'] as $row)
                <tr>
                    <td>{{ $row['employee_name'] }}</td>
                    <td>{{ $row['date'] }}</td>
                    <td>{{ $row['status'] }}</td>
                    <td>{{ $row['check_in_time'] ?? '-' }}</td>
                    <td>{{ $row['check_out_time'] ?? '-' }}</td>
                    <td>{{ $row['total_hours'] !== null ? number_format((float) $row['total_hours'], 2) : '-' }}</td>
                    <td>{{ $row['late_minutes'] }}</td>
                    <td>{{ $row['early_leave_minutes'] }}</td>
                    <td>{{ $row['overtime_hours'] !== null ? number_format((float) $row['overtime_hours'], 2) : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">No attendance details for this month.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
