<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\EmployeeSalary;
use App\Models\FinancialTransaction;
use App\Models\OvertimeRecord;
use App\Models\User;
use Tests\TestCase;

class PayrollCrudOperationsTest extends TestCase
{
    public function test_salary_crud_operations_work(): void
    {
        $this->withoutMiddleware();

        [$admin, $employee] = $this->createUsersInSameCompany();

        $storeResponse = $this->actingAs($admin)->post(route('admin.payroll.salaries.store'), [
            'user_id' => $employee->id,
            'basic_salary' => 10000,
            'total_allowances' => 1200,
            'total_deductions' => 300,
            'currency' => 'EGP',
            'payment_method' => 'bank_transfer',
            'bank_name' => 'NBE',
            'bank_account' => '123456789',
            'iban' => 'EG123456789',
            'effective_date' => now()->toDateString(),
        ]);

        $storeResponse->assertRedirect();

        $salary = EmployeeSalary::where('user_id', $employee->id)->where('is_active', true)->latest('id')->first();
        $this->assertNotNull($salary);

        $updateResponse = $this->actingAs($admin)->patch(route('admin.payroll.salaries.update', $salary->id), [
            'basic_salary' => 11000,
            'total_allowances' => 1500,
            'total_deductions' => 500,
            'currency' => 'EGP',
            'payment_method' => 'bank_transfer',
            'bank_name' => 'CIB',
            'bank_account' => '999999',
            'iban' => 'EG999999',
            'effective_date' => now()->addDay()->toDateString(),
        ]);

        $updateResponse->assertRedirect();

        $this->assertDatabaseHas('employee_salaries', [
            'id' => $salary->id,
            'basic_salary' => '11000.00',
            'total_allowances' => '1500.00',
            'total_deductions' => '500.00',
            'bank_name' => 'CIB',
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.payroll.salaries.delete', $salary->id));

        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('employee_salaries', ['id' => $salary->id]);
    }

    public function test_financial_transaction_crud_operations_work(): void
    {
        $this->withoutMiddleware();

        [$admin, $employee] = $this->createUsersInSameCompany();

        $storeResponse = $this->actingAs($admin)->post(route('admin.payroll.transactions.store'), [
            'user_id' => $employee->id,
            'type' => 'allowance',
            'category' => 'transport',
            'name' => 'Transportation allowance',
            'amount' => 350,
            'effective_date' => now()->toDateString(),
            'notes' => 'Monthly support',
            'is_taxable' => 1,
            'is_social_insurance' => 0,
            'is_recurring' => 1,
        ]);

        $storeResponse->assertRedirect();

        $transaction = FinancialTransaction::latest('id')->first();
        $this->assertNotNull($transaction);

        $updateResponse = $this->actingAs($admin)->patch(route('admin.payroll.transactions.update', $transaction->id), [
            'type' => 'bonus',
            'category' => 'performance',
            'name' => 'Performance bonus',
            'amount' => 500,
            'effective_date' => now()->addDay()->toDateString(),
            'notes' => 'Updated note',
            'is_taxable' => 1,
            'is_social_insurance' => 1,
        ]);

        $updateResponse->assertRedirect();

        $this->assertDatabaseHas('financial_transactions', [
            'id' => $transaction->id,
            'type' => 'bonus',
            'category' => 'performance',
            'amount' => '500.00',
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.payroll.transactions.delete', $transaction->id));

        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('financial_transactions', ['id' => $transaction->id]);
    }

    public function test_overtime_crud_operations_work(): void
    {
        $this->withoutMiddleware();

        [$admin, $employee] = $this->createUsersInSameCompany();

        $storeResponse = $this->actingAs($admin)->post(route('admin.payroll.overtime.store'), [
            'user_id' => $employee->id,
            'overtime_date' => now()->toDateString(),
            'hours' => 3,
            'overtime_type' => 'regular',
            'hourly_rate' => 120,
            'reason' => 'Deadline support',
        ]);

        $storeResponse->assertRedirect();

        $overtime = OvertimeRecord::latest('id')->first();
        $this->assertNotNull($overtime);

        $updateResponse = $this->actingAs($admin)->patch(route('admin.payroll.overtime.update', $overtime->id), [
            'user_id' => $employee->id,
            'overtime_date' => now()->addDay()->toDateString(),
            'hours' => 4,
            'overtime_type' => 'weekend',
            'hourly_rate' => 130,
            'reason' => 'Weekend production support',
        ]);

        $updateResponse->assertRedirect();

        $this->assertDatabaseHas('overtime_records', [
            'id' => $overtime->id,
            'hours' => '4.00',
            'overtime_type' => 'weekend',
            'hourly_rate' => '130.00',
            'total_amount' => '520.00',
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.payroll.overtime.delete', $overtime->id));

        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('overtime_records', ['id' => $overtime->id]);
    }

    /**
     * @return array{0: User, 1: User}
     */
    private function createUsersInSameCompany(): array
    {
        $company = Company::create([
            'name' => 'Test Company',
            'join_code' => Company::generateJoinCode(),
        ]);

        $admin = User::factory()->create(['company_id' => $company->id]);
        $employee = User::factory()->create(['company_id' => $company->id]);

        return [$admin, $employee];
    }
}
