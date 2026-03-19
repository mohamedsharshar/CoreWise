<?php

namespace Tests\Unit;

use App\Models\LeaveBalance;
use App\Models\User;
use Tests\TestCase;

class LeaveBalanceTest extends TestCase
{
    public function test_use_leave_updates_the_expected_balance_field(): void
    {
        $user = User::factory()->create();

        $leaveBalance = LeaveBalance::create([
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

        $result = $leaveBalance->useLeave('annual', 2);

        $this->assertTrue($result);
        $this->assertEquals(2.0, (float) $leaveBalance->fresh()->annual_used);
    }
}
