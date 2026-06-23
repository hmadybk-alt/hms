<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor', 'branch'])
            ->when(request('status'), fn ($query, string $status) => $query->where('status', $status))
            ->orderBy('starts_at')
            ->paginate(15)
            ->withQueryString();

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        return view('appointments.create', $this->formData());
    }

    public function store(Request $request)
    {
        Appointment::create($this->validatedData($request));

        return redirect()->route('appointments.index')->with('success', 'تم حجز الموعد بنجاح.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'branch', 'visit']);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        return view('appointments.edit', $this->formData($appointment));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $appointment->update($this->validatedData($request));

        return redirect()->route('appointments.index')->with('success', 'تم تحديث الموعد بنجاح.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'تم حذف الموعد بنجاح.');
    }

    private function formData(?Appointment $appointment = null): array
    {
        return [
            'appointment' => $appointment,
            'patients' => Patient::active()->orderBy('name')->get(),
            'doctors' => Doctor::active()->orderBy('name')->get(),
            'branches' => Branch::active()
                ->when(! request()->user()->isSuperAdmin(), fn ($query) => $query->whereKey(request()->user()->effectiveBranchId()))
                ->orderBy('name')->get(),
        ];
    }

    private function validatedData(Request $request): array
    {
        if (! $request->user()->isSuperAdmin()) {
            $request->merge(['branch_id' => $request->user()->effectiveBranchId()]);
        }

        $branchId = $request->integer('branch_id');

        return $request->validate([
            'patient_id' => ['required', Rule::exists('patients', 'id')->where('branch_id', $branchId)],
            'doctor_id' => ['required', Rule::exists('doctors', 'id')->where('branch_id', $branchId)],
            'branch_id' => ['required', 'exists:branches,id'],
            'starts_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:480'],
            'booking_fee' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0', 'lte:booking_fee'],
            'payment_status' => ['required', 'in:unpaid,partial,paid,refunded'],
            'payment_method' => ['nullable', 'required_unless:payment_status,unpaid', 'in:cash,card,bank_transfer,insurance,other'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'type' => ['required', 'in:consultation,follow_up,procedure,emergency'],
            'status' => ['required', 'in:scheduled,confirmed,checked_in,completed,cancelled,no_show'],
            'reason' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
