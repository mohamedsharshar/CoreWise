<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Task;
use App\Models\CalendarEvent;
use App\Models\WorkSchedule;
use App\Models\DisciplinaryAction;
use App\Models\HrLetter;
use App\Models\EmployeeSalary;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating manager and employee dummy data for COREWISE...');
        $faker = \Faker\Factory::create('ar_SA');
        $company = Company::where('join_code', 'COREWISE1')->first();

        if (!$company) {
            $this->command->error('Company COREWISE1 not found!');
            return;
        }

        $usersToCreate = [
            [
                'email' => 'manager@corewise.com',
                'name' => 'Line Manager',
                'username' => 'line_manager',
                'role' => 'manager',
                'attendance_type' => 'good'
            ],
            [
                'email' => 'employee@corewise.com',
                'name' => 'Staff Employee',
                'username' => 'staff_employee',
                'role' => 'employee',
                'attendance_type' => 'average'
            ],
            [
                'email' => 'good@corewise.com',
                'name' => 'Good Employee',
                'username' => 'good_employee',
                'role' => 'employee',
                'attendance_type' => 'good'
            ],
            [
                'email' => 'bad@corewise.com',
                'name' => 'Bad Employee',
                'username' => 'bad_employee',
                'role' => 'employee',
                'attendance_type' => 'bad'
            ]
        ];

        $createdUsers = [];

        foreach ($usersToCreate as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'username' => $userData['username'],
                    'password' => Hash::make('password'),
                    'company_id' => $company->id,
                    'role' => $userData['role'],
                    'email_verified_at' => now(),
                ]
            );
            
            if (!$user->hasRole($userData['role'])) {
                $user->assignRole($userData['role']);
            }
            
            $createdUsers[] = $user;

            // Work Schedule
            for ($day = 0; $day <= 4; $day++) { // Sunday to Thursday
                WorkSchedule::firstOrCreate([
                    'user_id' => $user->id,
                    'day_of_week' => $day,
                ], [
                    'start_time' => '09:00:00',
                    'end_time' => '17:00:00',
                    'is_working_day' => true,
                ]);
            }

            // Employee Salary
            $basic = $userData['role'] === 'manager' ? 15000 : 8000;
            $allowances = $userData['role'] === 'manager' ? 5000 : 2000;
            EmployeeSalary::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'basic_salary' => $basic,
                    'total_allowances' => $allowances,
                    'total_deductions' => 0,
                    'gross_salary' => $basic + $allowances,
                    'net_salary' => $basic + $allowances,
                    'effective_date' => now()->subMonths(6)->toDateString(),
                    'is_active' => true,
                ]
            );

            // Attendance Data (last 30 days)
            for ($d = 1; $d <= 30; $d++) {
                $date = Carbon::now()->subDays($d);
                if ($date->isFriday() || $date->isSaturday()) continue;

                if ($userData['attendance_type'] === 'good') {
                    $checkIn = $date->copy()->setTime(8, rand(45, 59));
                    $status = 'present';
                } elseif ($userData['attendance_type'] === 'bad') {
                    if (rand(1, 10) > 7) { // 30% absence
                        $status = 'absent';
                        $checkIn = null;
                        $checkOut = null;
                    } else {
                        $checkIn = $date->copy()->setTime(9, rand(15, 59));
                        $status = 'present';
                    }
                } else {
                    $checkIn = $date->copy()->setTime(rand(8, 9), rand(0, 59));
                    $status = 'present';
                }

                if ($status === 'present') {
                    $checkOut = $checkIn->copy()->addHours(8)->addMinutes(rand(0, 60));
                    $lateMinutes = $checkIn->format('H:i') > '09:00' ? $checkIn->diffInMinutes($date->copy()->setTime(9, 0)) : 0;
                } else {
                    $checkOut = null;
                    $lateMinutes = 0;
                }

                Attendance::firstOrCreate([
                    'user_id' => $user->id,
                    'date' => $date->toDateString(),
                ], [
                    'check_in_time' => $checkIn,
                    'check_out_time' => $checkOut,
                    'status' => $status,
                    'late_minutes' => $lateMinutes,
                    'early_leave_minutes' => 0,
                ]);
            }

            // Tasks
            for ($t = 1; $t <= 5; $t++) {
                Task::create([
                    'title' => ['en' => 'Task ' . $faker->word, 'ar' => 'مهمة ' . $faker->catchPhrase],
                    'description' => ['en' => $faker->realText, 'ar' => $faker->realText],
                    'assigned_to' => $user->id,
                    'assigned_by' => 1, // assuming admin is id 1
                    'priority' => $faker->randomElement(['low', 'medium', 'high', 'urgent']),
                    'status' => $faker->randomElement(['todo', 'in_progress', 'review', 'done']),
                    'due_date' => Carbon::now()->addDays(rand(-5, 10)),
                ]);
            }

            // Leave Request
            $startDate = Carbon::now()->addDays(rand(1, 10));
            $endDate = clone $startDate;
            $endDate->addDays(rand(1, 5));
            LeaveRequest::create([
                'user_id' => $user->id,
                'leave_type' => $faker->randomElement(['annual', 'sick', 'unpaid']),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'days_count' => $startDate->diffInDays($endDate) + 1,
                'reason' => $faker->sentence,
                'status' => $faker->randomElement(['pending', 'approved', 'rejected']),
            ]);

            // Disciplinary Action
            DisciplinaryAction::create([
                'company_id' => $company->id,
                'employee_id' => $user->id,
                'action_by' => 1,
                'violation_type' => $faker->randomElement(['late_attendance', 'unauthorized_absence', 'misconduct']),
                'action_type' => $faker->randomElement(['verbal_warning', 'written_warning']),
                'description' => $faker->sentence,
                'status' => 'draft',
            ]);

            // HR Letters
            HrLetter::create([
                'company_id' => $company->id,
                'employee_id' => $user->id,
                'issued_by' => 1,
                'letter_type' => $faker->randomElement(['introduction', 'salary', 'experience']),
                'content' => $faker->realText,
                'status' => 'issued',
            ]);
        }

        // Add some Calendar Events
        for ($e = 1; $e <= 10; $e++) {
            $eventDate = Carbon::now()->addDays(rand(-5, 15));
            CalendarEvent::create([
                'title' => 'اجتماع ' . $faker->word,
                'description' => $faker->sentence,
                'date' => $eventDate->toDateString(),
                'start_time' => sprintf('%02d:00:00', rand(10, 14)),
                'end_time' => sprintf('%02d:00:00', rand(15, 17)),
                'type' => $faker->randomElement(['meeting', 'holiday', 'event']),
                'created_by' => 1, // admin
                'color' => $faker->randomElement(['#4F46E5', '#10B981', '#F59E0B', '#EF4444']),
            ]);
        }

        $this->command->info('✅ Manager and Employee data seeded successfully!');
    }
}
