<?php

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Section;
use App\Models\User;

beforeEach(function () {
    $this->firstBranch = Branch::create(['name' => 'الفرع الأول', 'code' => 'B1', 'status' => 'active']);
    $this->secondBranch = Branch::create(['name' => 'الفرع الثاني', 'code' => 'B2', 'status' => 'active']);
    $this->firstSection = Section::create(['branch_id' => $this->firstBranch->id, 'name' => 'عام 1', 'code' => 'G1', 'status' => 'active']);
    $this->secondSection = Section::create(['branch_id' => $this->secondBranch->id, 'name' => 'عام 2', 'code' => 'G2', 'status' => 'active']);
    $this->firstDoctor = Doctor::factory()->create(['branch_id' => $this->firstBranch->id, 'section_id' => $this->firstSection->id]);
    $this->secondDoctor = Doctor::factory()->create(['branch_id' => $this->secondBranch->id, 'section_id' => $this->secondSection->id]);
    $this->firstPatient = Patient::factory()->create(['branch_id' => $this->firstBranch->id]);
    $this->secondPatient = Patient::factory()->create(['branch_id' => $this->secondBranch->id]);
    $this->branchUser = User::factory()->create(['branch_id' => $this->firstBranch->id]);
});

it('scopes operational and financial queries to the user branch', function () {
    Appointment::factory()->create(['branch_id' => $this->firstBranch->id, 'patient_id' => $this->firstPatient->id, 'doctor_id' => $this->firstDoctor->id]);
    Appointment::factory()->create(['branch_id' => $this->secondBranch->id, 'patient_id' => $this->secondPatient->id, 'doctor_id' => $this->secondDoctor->id]);
    Invoice::factory()->create(['branch_id' => $this->firstBranch->id, 'patient_id' => $this->firstPatient->id, 'paid_amount' => 100, 'total' => 100]);
    Invoice::factory()->create(['branch_id' => $this->secondBranch->id, 'patient_id' => $this->secondPatient->id, 'paid_amount' => 900, 'total' => 900]);

    $this->actingAs($this->branchUser);

    expect(Appointment::count())->toBe(1)
        ->and(Invoice::sum('paid_amount'))->toEqual(100.0)
        ->and(Patient::pluck('id')->all())->toBe([$this->firstPatient->id]);
});

it('returns not found when a user requests another branch invoice', function () {
    $permission = Permission::create(['name' => 'invoices.manage', 'display_name' => 'الفواتير', 'group' => 'المالية']);
    $role = Role::create(['name' => 'accountant-test', 'display_name' => 'محاسب']);
    $role->permissions()->attach($permission);
    $this->branchUser->roles()->attach($role);
    $invoice = Invoice::factory()->create(['branch_id' => $this->secondBranch->id, 'patient_id' => $this->secondPatient->id]);

    $this->actingAs($this->branchUser)
        ->get(route('invoices.show', $invoice))
        ->assertNotFound();
});

it('rejects appointment relationships from another branch', function () {
    $permission = Permission::create(['name' => 'appointments.manage', 'display_name' => 'الحجوزات', 'group' => 'التشغيل']);
    $role = Role::create(['name' => 'reception-test', 'display_name' => 'استقبال']);
    $role->permissions()->attach($permission);
    $this->branchUser->roles()->attach($role);

    $this->actingAs($this->branchUser)
        ->post(route('appointments.store'), [
            'branch_id' => $this->secondBranch->id,
            'patient_id' => $this->secondPatient->id,
            'doctor_id' => $this->secondDoctor->id,
            'starts_at' => now()->addDay(),
            'duration_minutes' => 30,
            'booking_fee' => 50,
            'paid_amount' => 0,
            'payment_status' => 'unpaid',
            'type' => 'consultation',
            'status' => 'scheduled',
        ])
        ->assertSessionHasErrors(['patient_id', 'doctor_id']);
});

it('derives a doctor user branch from the linked doctor', function () {
    $doctorUser = User::factory()->create(['doctor_id' => $this->secondDoctor->id, 'branch_id' => null]);

    expect($doctorUser->effectiveBranchId())->toBe($this->secondBranch->id);
});

it('shows branch-tagged sections and rejects a section from another branch for doctors', function () {
    $permission = Permission::create(['name' => 'doctors.manage', 'display_name' => 'الأطباء', 'group' => 'العيادات']);
    $role = Role::create(['name' => 'doctor-manager-test', 'display_name' => 'إدارة الأطباء']);
    $role->permissions()->attach($permission);
    $this->branchUser->roles()->attach($role);

    $this->actingAs($this->branchUser)
        ->get(route('doctors.create'))
        ->assertSuccessful()
        ->assertSee('data-doctor-branch', false)
        ->assertSee('data-branch-id="'.$this->firstBranch->id.'"', false)
        ->assertDontSee('data-branch-id="'.$this->secondBranch->id.'"', false);

    $this->actingAs($this->branchUser)
        ->post(route('doctors.store'), [
            'branch_id' => $this->firstBranch->id,
            'section_id' => $this->secondSection->id,
            'name' => 'طبيب جديد',
            'code' => 'DOC-NEW',
            'specialty' => 'باطنية',
            'consultation_fee' => 50,
            'status' => 'active',
        ])
        ->assertSessionHasErrors('section_id');
});
