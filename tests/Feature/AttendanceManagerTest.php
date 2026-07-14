<?php

namespace Tests\Feature;

use App\Livewire\AttendanceManager;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Models\Shift;
use Livewire\Livewire;
use Tests\TestCase;

class AttendanceManagerTest extends TestCase
{
    protected function setupUserWithShift(string $startTime = '09:00', string $endTime = '17:00')
    {
        $company = \App\Models\Company::create([
            'name' => ['en' => 'Test Company', 'ar' => 'شركة تجريبية'],
            'email' => 'test@company.com',
            'join_code' => \Illuminate\Support\Str::random(10),
        ]);
        $user = User::factory()->create(['company_id' => $company->id]);
        
        $shift = Shift::create([
            'company_id' => $company->id,
            'name' => 'Test Shift',
            'start_time' => $startTime,
            'end_time' => $endTime,
            'expected_work_minutes' => 480,
            'break_duration' => 60,
            'working_days' => [0, 1, 2, 3, 4, 5, 6], // All days
            'grace_before' => 60,
            'attendance_cutoff_minutes' => 240,
            'late_grace_time' => 15,
            'early_leave_grace_time' => 15,
            'is_overnight' => false,
            'shift_type' => 'fixed',
        ]);

        $user->shifts()->attach($shift->id, [
            'is_active' => true,
            'start_date' => now()->subDay()->toDateString(),
        ]);

        return $user;
    }
    public function test_livewire_renders_checked_out_state_with_cancel_action(): void
    {
        $this->configureAttendanceSettings();
        $user = $this->setupUserWithShift('09:00', '17:00');
        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(17, 15));

        Attendance::create([
            'user_id' => $user->id,
            'date' => now()->toDateString(),
            'check_in_time' => now()->copy()->setTime(9, 20),
            'check_out_time' => now()->copy()->setTime(17, 5),
        ]);

        $this->actingAs($user);

        Livewire::test(AttendanceManager::class)
            ->assertSee(__('attendance.day_completed'))
            ->assertSee(__('attendance.cancel_checkout'));
    }

    public function test_livewire_check_in_uses_model_derived_schedule_status(): void
    {
        $this->configureAttendanceSettings();
        $user = $this->setupUserWithShift('10:00', '18:00');

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 20));

        $this->actingAs($user);

        Livewire::test(AttendanceManager::class)
            ->call('checkIn');

        $attendance = Attendance::where('user_id', $user->id)->firstOrFail();

        $this->assertSame('present', $attendance->status);
        $this->assertFalse($attendance->is_late);
    }

    private function configureAttendanceSettings(array $overrides = []): void
    {
        $settings = array_merge([
            'work_start_time' => '09:00',
            'work_end_time' => '17:00',
            'late_threshold_minutes' => 15,
            'half_day_hours' => 4,
            'full_day_hours' => 8,
        ], $overrides);

        foreach ($settings as $key => $value) {
            AttendanceSetting::setValue($key, $value);
        }
    }
}
