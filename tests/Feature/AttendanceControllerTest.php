<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\LeaveBalance;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Models\Shift;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class AttendanceControllerTest extends TestCase
{
    use RefreshDatabase;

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
            'working_days' => [0, 1, 2, 3, 4, 5, 6],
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

    public function test_guest_cannot_access_attendance(): void
    {
        $response = $this->get('/dashboard/attendance');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_attendance(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/attendance');

        $response->assertOk();
    }

    public function test_recent_attendance_widget_is_paginated(): void
    {
        $user = User::factory()->create();

        foreach (range(0, 5) as $daysAgo) {
            Attendance::create([
                'user_id' => $user->id,
                'date' => now()->subDays($daysAgo)->toDateString(),
                'check_in_time' => now()->subDays($daysAgo)->setTime(9, 0),
                'check_out_time' => now()->subDays($daysAgo)->setTime(17, 0),
            ]);
        }

        $response = $this->actingAs($user)->get('/dashboard/attendance');

        /** @var \Illuminate\Pagination\LengthAwarePaginator $recentAttendance */
        $recentAttendance = $response->viewData('recentAttendance');

        $response->assertOk();
        $this->assertInstanceOf(LengthAwarePaginator::class, $recentAttendance);
        $this->assertCount(5, $recentAttendance->items());
        $this->assertSame(2, $recentAttendance->lastPage());
    }

    public function test_user_can_check_in(): void
    {
        $user = $this->setupUserWithShift('09:00', '17:00');
        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 0));

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-in', [
            'location' => 'Office',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_double_check_in(): void
    {
        $user = $this->setupUserWithShift('09:00', '17:00');
        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 0));

        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $response->assertStatus(400)->assertJson(['success' => false]);
    }

    public function test_check_in_marks_user_late_using_default_settings_when_no_schedule_exists(): void
    {
        $this->configureAttendanceSettings();
        $user = $this->setupUserWithShift('09:00', '17:00');

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 20));

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('is_late', true)
            ->assertJsonPath('minutes_late', 5);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'status' => 'late',
            'is_late' => 1,
            'late_minutes' => 5,
        ]);
    }

    public function test_check_in_uses_user_work_schedule_instead_of_global_setting(): void
    {
        $this->configureAttendanceSettings([
            'work_start_time' => '09:00',
        ]);

        $user = clone $this->setupUserWithShift('10:00', '18:00');
        
        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 20));

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-in');
        
        if ($response->status() !== 200) {
            dump($response->json());
        }

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('is_late', false)
            ->assertJsonPath('minutes_late', 0);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'status' => 'present',
            'is_late' => 0,
            'late_minutes' => 0,
        ]);
    }

    public function test_user_can_check_out_after_check_in(): void
    {
        $user = $this->setupUserWithShift('09:00', '17:00');
        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 0));

        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');
        
        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(17, 0));
        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_short_attendance_is_marked_as_partial_after_check_out(): void
    {
        $this->configureAttendanceSettings();
        $user = clone $this->setupUserWithShift('09:00', '17:00');

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 0));
        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(11, 30));
        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('attendance.status', 'partial');

        $attendance = Attendance::where('user_id', $user->id)->firstOrFail();

        $this->assertSame('partial', $attendance->status);
        $this->assertEquals(2.5, (float) $attendance->total_hours);
        $this->assertTrue($attendance->is_early_leave);
    }

    public function test_short_attendance_on_non_working_day_is_marked_as_partial_after_check_out(): void
    {
        $this->configureAttendanceSettings();
        $user = clone $this->setupUserWithShift('09:00', '17:00');
        
        $shift = $user->currentShift()->first();
        $shift->update(['working_days' => [0, 1, 2, 3, 4]]); // Exclude 5 (Friday) and 6 (Saturday)

        $this->travelTo(now()->setDate(2026, 3, 21)->setTime(14, 3));
        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $this->travelTo(now()->setDate(2026, 3, 21)->setTime(14, 42));
        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('attendance.status', 'partial');

        $attendance = Attendance::where('user_id', $user->id)->firstOrFail();

        $this->assertSame('partial', $attendance->status);
        $this->assertEquals(0.65, round((float) $attendance->total_hours, 2));
        $this->assertFalse($attendance->is_late);
        $this->assertFalse($attendance->is_early_leave);
    }

    public function test_cancel_check_out_restores_late_status(): void
    {
        $this->configureAttendanceSettings();
        $user = clone $this->setupUserWithShift('09:00', '17:00');

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 20));
        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(17, 5));
        $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/cancel-checkout');

        $response->assertOk()->assertJson(['success' => true]);

        $attendance = Attendance::where('user_id', $user->id)->firstOrFail();

        $this->assertNull($attendance->check_out_time);
        $this->assertNull($attendance->total_hours);
        $this->assertSame('late', $attendance->status);
        $this->assertTrue($attendance->is_late);
    }

    public function test_user_cannot_check_out_without_check_in(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response->assertStatus(400)->assertJson(['success' => false]);
    }

    public function test_user_can_get_attendance_history(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/dashboard/attendance/history');

        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_user_can_submit_leave_request(): void
    {
        $user = User::factory()->create();

        LeaveBalance::create([
            'user_id' => $user->id,
            'annual_leave' => 21,
            'annual_used' => 0,
            'sick_leave' => 14,
            'sick_used' => 0,
            'personal_leave' => 5,
            'personal_used' => 0,
            'travel_allowance' => 6,
            'travel_used' => 0,
        ]);

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/leave-request', [
            'leave_type' => 'annual',
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addDays(3)->format('Y-m-d'),
            'reason' => 'Family vacation planned for next week.',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_leave_request_is_rejected_when_balance_is_insufficient(): void
    {
        $user = User::factory()->create();

        LeaveBalance::create([
            'user_id' => $user->id,
            'annual_leave' => 1,
            'annual_used' => 0,
            'sick_leave' => 14,
            'sick_used' => 0,
            'personal_leave' => 5,
            'personal_used' => 0,
            'travel_allowance' => 6,
            'travel_used' => 0,
        ]);

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/leave-request', [
            'leave_type' => 'annual',
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addDays(2)->format('Y-m-d'),
            'reason' => 'Family vacation planned for next week.',
        ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false);
    }

    public function test_leave_request_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/leave-request', []);

        $response->assertStatus(422);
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
