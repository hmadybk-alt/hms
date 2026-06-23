<?php

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\InsuranceCompany;
use App\Models\MedicalOrder;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\PatientInsurance;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Section;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Visit;

it('provides the foundation tables and relationships for a clinic system', function () {
    $user = User::factory()->create();

    $branch = Branch::create([
        'name' => 'Main Branch',
        'code' => 'MAIN-FOUND',
        'city' => 'Tripoli',
        'status' => 'active',
    ]);

    $section = Section::create([
        'branch_id' => $branch->id,
        'name' => 'General Medicine',
        'code' => 'GEN-FOUND',
        'status' => 'active',
    ]);

    $doctor = Doctor::create([
        'branch_id' => $branch->id,
        'section_id' => $section->id,
        'name' => 'Dr Foundation',
        'code' => 'DR-FOUND',
        'specialty' => 'General',
        'consultation_fee' => 100,
        'status' => 'active',
    ]);

    $patient = Patient::create([
        'medical_number' => 'P-FOUND',
        'name' => 'Foundation Patient',
        'phone' => '0911111111',
        'gender' => 'male',
        'status' => 'active',
    ]);

    $visit = Visit::create([
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'visited_at' => now(),
        'chief_complaint' => 'Headache',
        'temperature' => 37.2,
        'pulse' => 80,
        'blood_pressure' => '120/80',
        'diagnosis' => 'Tension headache',
        'treatment_plan' => 'Medication and rest',
        'requested_tests' => 'CBC',
    ]);

    $insuranceCompany = InsuranceCompany::create([
        'name' => 'Care Insurance',
        'code' => 'CARE',
        'default_coverage_percentage' => 70,
        'status' => 'active',
    ]);

    PatientInsurance::create([
        'patient_id' => $patient->id,
        'insurance_company_id' => $insuranceCompany->id,
        'policy_number' => 'POL-001',
        'coverage_percentage' => 70,
        'status' => 'active',
    ]);

    $medicine = Medicine::create([
        'branch_id' => $branch->id,
        'name' => 'Paracetamol',
        'code' => 'MED-PARA',
        'quantity' => 20,
        'reorder_level' => 30,
        'sale_price' => 2.5,
        'status' => 'active',
    ]);

    $prescription = Prescription::create([
        'visit_id' => $visit->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'number' => 'RX-001',
        'prescribed_at' => today(),
        'status' => 'active',
    ]);

    PrescriptionItem::create([
        'prescription_id' => $prescription->id,
        'medicine_id' => $medicine->id,
        'medicine_name' => $medicine->name,
        'dosage' => '500mg',
        'duration' => '3 days',
        'quantity' => 6,
    ]);

    MedicalOrder::create([
        'visit_id' => $visit->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'branch_id' => $branch->id,
        'number' => 'LAB-001',
        'type' => 'lab',
        'service_name' => 'CBC',
        'status' => 'requested',
    ]);

    StockMovement::create([
        'medicine_id' => $medicine->id,
        'branch_id' => $branch->id,
        'patient_id' => $patient->id,
        'prescription_id' => $prescription->id,
        'created_by' => $user->id,
        'type' => 'dispense',
        'quantity' => -6,
        'unit_price' => 2.5,
        'moved_at' => now(),
    ]);

    AuditLog::create([
        'user_id' => $user->id,
        'event' => 'created',
        'auditable_type' => Visit::class,
        'auditable_id' => $visit->id,
        'new_values' => ['diagnosis' => 'Tension headache'],
    ]);

    expect($patient->fresh()->patientInsurances)->toHaveCount(1)
        ->and($visit->fresh()->prescriptions)->toHaveCount(1)
        ->and($visit->fresh()->medicalOrders)->toHaveCount(1)
        ->and($medicine->fresh()->isLowStock())->toBeTrue()
        ->and($medicine->fresh()->stockMovements)->toHaveCount(1)
        ->and($user->fresh()->auditLogs)->toHaveCount(1);
});
