<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class DummyTeamDataSeeder extends Seeder
{
    public function run()
    {
        $manager = User::where('role', 'manager')->first();
        if (!$manager) {
            $this->command->info('No manager found, creating one...');
            $manager = User::create([
                'name' => 'Manager User',
                'email' => 'manager@example.com',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'company_id' => 1,
            ]);
            $manager->assignRole('manager');
        }

        $companyId = $manager->company_id ?? 1;

        $this->command->info("Seeding team data for Manager ID: {$manager->id}");

        // Create 3 employees under this manager
        $employees = [];
        for ($i = 1; $i <= 3; $i++) {
            $emp = User::firstOrCreate([
                'email' => "employee{$i}@team.com"
            ], [
                'name' => "Employee {$i}",
                'username' => "employee{$i}",
                'password' => Hash::make('password'),
                'role' => 'employee',
                'manager_id' => $manager->id,
                'company_id' => $companyId,
                'job_title' => 'مطور برمجيات',
            ]);
            
            // Ensure manager_id is set
            $emp->update(['manager_id' => $manager->id]);
            $emp->assignRole('employee');
            $employees[] = $emp;
        }

        // Create Attendance for today and past 5 days
        $statuses = ['present', 'present', 'present', 'late', 'absent'];
        $today = Carbon::today();
        
        foreach ($employees as $emp) {
            for ($i = 0; $i < 6; $i++) {
                $date = $today->copy()->subDays($i);
                
                // Skip weekends (Friday/Saturday in some regions, let's just create them for simplicity)
                if ($date->isWeekend()) {
                    continue;
                }

                $status = $statuses[array_rand($statuses)];
                
                $checkIn = $date->copy()->setHour(9)->setMinute(rand(0, 30));
                $checkOut = $date->copy()->setHour(17)->setMinute(rand(0, 30));
                
                if ($status === 'late') {
                    $checkIn->setHour(10);
                }
                if ($status === 'absent') {
                    $checkIn = null;
                    $checkOut = null;
                }

                Attendance::updateOrCreate([
                    'user_id' => $emp->id,
                    'date' => $date->format('Y-m-d'),
                ], [
                    'check_in_time' => $checkIn ? $checkIn->format('Y-m-d H:i:s') : null,
                    'check_out_time' => $checkOut ? $checkOut->format('Y-m-d H:i:s') : null,
                    'status' => $status,
                    'is_late' => $status === 'late',
                    'is_absent' => $status === 'absent',
                    'has_overtime' => false,
                    'total_hours' => $status === 'absent' ? 0 : 8,
                ]);
            }
            
            // Create a Leave Request for each employee
            LeaveRequest::updateOrCreate([
                'user_id' => $emp->id,
                'start_date' => $today->copy()->addDays(rand(1, 10))->format('Y-m-d'),
            ], [
                'end_date' => $today->copy()->addDays(rand(12, 15))->format('Y-m-d'),
                'leave_type' => ['annual', 'sick', 'emergency'][array_rand(['annual', 'sick', 'emergency'])],
                'status' => 'pending',
                'reason' => 'Dummy leave request reason for testing',
                'days_count' => rand(1, 5)
            ]);
        }

        $this->command->info('Dummy team data seeded successfully!');
    }
}
