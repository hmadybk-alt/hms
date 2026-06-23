<?php

use App\Models\Branch;
use App\Models\Payroll;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

it('allows accountants to pay employee salaries', function () {
    $branch = Branch::create(['name' => 'الفرع الرئيسي', 'code' => 'MAIN', 'status' => 'active']);
    $permission = Permission::create([
        'name' => 'payrolls.manage',
        'display_name' => 'إدارة رواتب الموظفين',
        'group' => 'المالية',
    ]);

    $role = Role::create([
        'name' => 'accountant',
        'display_name' => 'محاسب',
    ]);
    $role->permissions()->attach($permission);

    $accountant = User::factory()->create(['branch_id' => $branch->id]);
    $accountant->roles()->attach($role);
    $employee = User::factory()->create(['branch_id' => $branch->id, 'name' => 'Employee One']);

    $this->actingAs($accountant)
        ->get(route('payrolls.index'))
        ->assertSuccessful();

    $this->actingAs($accountant)
        ->post(route('payrolls.store'), [
            'employee_id' => $employee->id,
            'period_month' => '2026-06',
            'basic_salary' => 1500,
            'allowances' => 250,
            'deductions' => 100,
            'paid_amount' => 1650,
            'payment_method' => 'bank_transfer',
            'status' => 'paid',
            'paid_at' => '2026-06-30 10:00:00',
        ])
        ->assertRedirect(route('payrolls.index'));

    $payroll = Payroll::with(['employee', 'payer'])->firstOrFail();

    expect($payroll->employee->is($employee))->toBeTrue()
        ->and($payroll->branch_id)->toBe($branch->id)
        ->and($payroll->payer->is($accountant))->toBeTrue()
        ->and($payroll->period_month->format('Y-m-d'))->toBe('2026-06-01')
        ->and($payroll->netSalary())->toBe(1650.0)
        ->and($payroll->balance())->toBe(0.0);
});
