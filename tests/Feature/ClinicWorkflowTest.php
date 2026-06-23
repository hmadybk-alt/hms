<?php

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Section;
use App\Models\User;
use App\Models\Visit;

it('manages the main clinic workflow', function () {
    $this->actingAs(User::factory()->create(['is_super_admin' => true]));

    $branch = Branch::create([
        'name' => 'الفرع الرئيسي',
        'code' => 'MAIN',
        'status' => 'active',
    ]);

    $section = Section::create([
        'branch_id' => $branch->id,
        'name' => 'الباطنة',
        'code' => 'INT',
        'status' => 'active',
    ]);

    $this->post(route('patients.store'), [
        'medical_number' => 'P-1001',
        'name' => 'أحمد سالم',
        'phone' => '0910000000',
        'gender' => 'male',
        'status' => 'active',
    ])->assertRedirect(route('patients.index'));

    $patient = Patient::firstOrFail();

    $this->post(route('doctors.store'), [
        'branch_id' => $branch->id,
        'section_id' => $section->id,
        'name' => 'د. ليلى منصور',
        'code' => 'DR-01',
        'specialty' => 'باطنة',
        'consultation_fee' => 75,
        'status' => 'active',
    ])->assertRedirect(route('doctors.index'));

    $doctor = Doctor::firstOrFail();

    $this->post(route('appointments.store'), [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'branch_id' => $branch->id,
        'starts_at' => now()->addHour()->format('Y-m-d H:i:s'),
        'duration_minutes' => 30,
        'booking_fee' => 75,
        'paid_amount' => 25,
        'payment_status' => 'partial',
        'payment_method' => 'cash',
        'type' => 'consultation',
        'status' => 'scheduled',
    ])->assertRedirect(route('appointments.index'));

    $appointment = Appointment::firstOrFail();
    expect($appointment->balance())->toBe(50.0);

    $this->post(route('visits.store'), [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'appointment_id' => $appointment->id,
        'visited_at' => now()->format('Y-m-d H:i:s'),
        'diagnosis' => 'إجهاد عام',
        'treatment_plan' => 'راحة ومتابعة',
    ])->assertRedirect(route('visits.index'));

    $visit = Visit::firstOrFail();

    $this->post(route('invoices.store'), [
        'patient_id' => $patient->id,
        'visit_id' => $visit->id,
        'number' => 'INV-1001',
        'issued_at' => today()->format('Y-m-d'),
        'subtotal' => 75,
        'discount' => 5,
        'tax' => 0,
        'paid_amount' => 70,
        'status' => 'paid',
    ])->assertRedirect(route('invoices.index'));

    expect(Invoice::firstOrFail()->total)->toEqual('70.00');

    foreach ([
        route('dashboardController.main'),
        route('patients.index'),
        route('doctors.index'),
        route('appointments.index'),
        route('visits.index'),
        route('invoices.index'),
    ] as $url) {
        $this->get($url)->assertSuccessful();
    }
});
