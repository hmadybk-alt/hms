<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

it('allows super admin to access protected resources', function () {
    $user = User::factory()->create(['is_super_admin' => true]);

    $this->actingAs($user)
        ->get(route('users.index'))
        ->assertSuccessful();
});

it('allows users through assigned role permissions', function () {
    $permission = Permission::create([
        'name' => 'users.manage',
        'display_name' => 'إدارة المستخدمين',
        'group' => 'النظام',
    ]);

    $role = Role::create([
        'name' => 'manager',
        'display_name' => 'مدير',
    ]);
    $role->permissions()->attach($permission);

    $user = User::factory()->create();
    $user->roles()->attach($role);

    $this->actingAs($user)
        ->get(route('users.index'))
        ->assertSuccessful();
});

it('blocks users without the required permission', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('users.index'))
        ->assertForbidden();
});

it('allows accountants to access payroll resources', function () {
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

    $user = User::factory()->create();
    $user->roles()->attach($role);

    $this->actingAs($user)
        ->get(route('payrolls.index'))
        ->assertSuccessful();
});

it('hides sidebar links for resources the user cannot access', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboardController.main'))
        ->assertSuccessful()
        ->assertDontSee(route('patients.index'), false)
        ->assertDontSee(route('doctors.index'), false)
        ->assertDontSee(route('appointments.index'), false)
        ->assertDontSee(route('visits.index'), false)
        ->assertDontSee(route('invoices.index'), false)
        ->assertDontSee(route('payrolls.index'), false)
        ->assertDontSee(route('users.index'), false)
        ->assertDontSee(route('roles.index'), false)
        ->assertDontSee(route('branches.index'), false)
        ->assertDontSee(route('sections.index'), false);
});

it('shows only permitted finance links to accountants', function () {
    $permissions = collect(['invoices.manage', 'payrolls.manage'])->map(fn (string $permission) => Permission::create([
        'name' => $permission,
        'display_name' => $permission,
        'group' => 'المالية',
    ]));

    $role = Role::create([
        'name' => 'accountant',
        'display_name' => 'محاسب',
    ]);
    $role->permissions()->attach($permissions->pluck('id'));

    $user = User::factory()->create();
    $user->roles()->attach($role);

    $this->actingAs($user)
        ->get(route('dashboardController.main'))
        ->assertSuccessful()
        ->assertSee(route('invoices.index'), false)
        ->assertSee(route('payrolls.index'), false)
        ->assertDontSee(route('patients.index'), false)
        ->assertDontSee(route('doctors.index'), false)
        ->assertDontSee(route('users.index'), false)
        ->assertDontSee(route('roles.index'), false);
});
