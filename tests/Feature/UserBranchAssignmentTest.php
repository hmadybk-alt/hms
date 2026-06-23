<?php

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Role;
use App\Models\Section;
use App\Models\User;

beforeEach(function () {
    $this->superAdmin = User::factory()->create(['is_super_admin' => true]);
    $this->branch = Branch::create([
        'name' => 'فرع طرابلس',
        'code' => 'TRIPOLI',
        'status' => 'active',
    ]);
});

it('requires a branch when creating a regular user', function () {
    $role = Role::create(['name' => 'reception', 'display_name' => 'الاستقبال']);

    $this->actingAs($this->superAdmin)
        ->post(route('users.store'), [
            'name' => 'Reception User',
            'email' => 'reception@example.com',
            'password' => 'password123',
            'roles' => [$role->id],
        ])
        ->assertSessionHasErrors('branch_id');
});

it('assigns a regular user to the selected branch', function () {
    $role = Role::create(['name' => 'reception', 'display_name' => 'الاستقبال']);

    $this->actingAs($this->superAdmin)
        ->post(route('users.store'), [
            'branch_id' => $this->branch->id,
            'name' => 'Reception User',
            'email' => 'reception@example.com',
            'password' => 'password123',
            'roles' => [$role->id],
        ])
        ->assertRedirect(route('users.index'));

    $user = User::where('email', 'reception@example.com')->firstOrFail();

    expect($user->branch_id)->toBe($this->branch->id)
        ->and($user->roles)->toHaveCount(1)
        ->and($user->roles->first()->is($role))->toBeTrue();
});

it('allows doctors to be created without a branch', function () {
    $doctorRole = Role::create(['name' => 'doctor', 'display_name' => 'طبيب']);
    $section = Section::create(['branch_id' => $this->branch->id, 'name' => 'العيادة', 'code' => 'CLINIC', 'status' => 'active']);
    $doctor = Doctor::factory()->create(['branch_id' => $this->branch->id, 'section_id' => $section->id]);

    $this->actingAs($this->superAdmin)
        ->post(route('users.store'), [
            'name' => 'Doctor User',
            'email' => 'doctor@example.com',
            'password' => 'password123',
            'roles' => [$doctorRole->id],
            'doctor_id' => $doctor->id,
        ])
        ->assertRedirect(route('users.index'));

    $user = User::where('email', 'doctor@example.com')->firstOrFail();

    expect($user->branch_id)->toBeNull()
        ->and($user->doctor_id)->toBe($doctor->id)
        ->and($user->effectiveBranchId())->toBe($this->branch->id);
});

it('does not attach a super user to a branch', function () {
    $this->actingAs($this->superAdmin)
        ->post(route('users.store'), [
            'branch_id' => $this->branch->id,
            'name' => 'Another Super Admin',
            'email' => 'super@example.com',
            'password' => 'password123',
            'is_super_admin' => true,
        ])
        ->assertRedirect(route('users.index'));

    expect(User::where('email', 'super@example.com')->firstOrFail()->branch_id)->toBeNull();
});
