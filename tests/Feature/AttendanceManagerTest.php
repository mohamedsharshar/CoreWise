<?php

namespace Tests\Feature;

use App\Livewire\AttendanceManager;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\User;
use App\Models\WorkSchedule;
use Livewire\Livewire;
use Tests\TestCase;

class AttendanceManagerTest extends TestCase
{
    public function test_livewire_check_in_uses_model_derived_schedule_status(): void
    {
        $this->configureAttendanceSettings();
        $user = User::factory()->create();

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 20));

        WorkSchedule::create([
            'user_id' => $user->id,
            'day_of_week' => now()->dayOfWeek,
            'start_time' => '10:00',
            'end_time' => '18:00',
            'is_working_day' => true,
        ]);

        $this->actingAs($user);

        Livewire::test(AttendanceManager::class)
            ->call('checkIn')
            ->assertDispatched('refreshAttendance');

        $attendance = Attendance::where('user_id', $user->id)->firstOrFail();

        $this->assertSame('present', $attendance->status);
        $this->assertFalse($attendance->is_late);
    }

    public function test_livewire_cancel_checkout_restores_late_status(): void
    {
        $this->configureAttendanceSettings();
        $user = User::factory()->create();

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(17, 15));

        Attendance::create([
            'user_id' => $user->id,
            'date' => now()->toDateString(),
            'check_in_time' => now()->copy()->setTime(9, 20),
            'check_out_time' => now()->copy()->setTime(17, 5),
        ]);

        $this->actingAs($user);

        Livewire::test(AttendanceManager::class)
            ->call('confirmCancelCheckout')
            ->assertDispatched('refreshAttendance');

        $attendance = Attendance::where('user_id', $user->id)->firstOrFail();

        $this->assertNull($attendance->check_out_time);
        $this->assertNull($attendance->total_hours);
        $this->assertSame('late', $attendance->status);
        $this->assertTrue($attendance->is_late);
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
