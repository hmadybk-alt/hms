<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::query()
            ->when(request('search'), function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('medical_number', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create', $this->formData());
    }

    public function store(Request $request)
    {
        Patient::create($this->validatedData($request));

        return redirect()->route('patients.index')->with('success', 'تم إضافة المريض بنجاح.');
    }

    public function show(Patient $patient)
    {
        $patient->load(['appointments.doctor', 'visits.doctor', 'invoices']);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', $this->formData($patient));
    }

    public function update(Request $request, Patient $patient)
    {
        $patient->update($this->validatedData($request, $patient));

        return redirect()->route('patients.index')->with('success', 'تم تحديث بيانات المريض بنجاح.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'تم حذف المريض بنجاح.');
    }

    private function validatedData(Request $request, ?Patient $patient = null): array
    {
        if (! $request->user()->isSuperAdmin()) {
            $request->merge(['branch_id' => $request->user()->effectiveBranchId()]);
        } elseif (! $request->filled('branch_id') && Branch::query()->count() === 1) {
            $request->merge(['branch_id' => Branch::query()->value('id')]);
        }

        return $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'medical_number' => ['required', 'string', 'max:40', Rule::unique('patients')->ignore($patient?->id)],
            'name' => ['required', 'string', 'max:140'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'gender' => ['required', 'in:male,female'],
            'birth_date' => ['nullable', 'date'],
            'blood_type' => ['nullable', 'string', 'max:5'],
            'national_id' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'emergency_contact_name' => ['nullable', 'string', 'max:120'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'allergies' => ['nullable', 'string'],
            'medical_history' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }

    private function formData(?Patient $patient = null): array
    {
        $branches = Branch::active()
            ->when(! request()->user()->isSuperAdmin(), fn ($query) => $query->whereKey(request()->user()->effectiveBranchId()))
            ->orderBy('name')->get();

        return compact('patient', 'branches');
    }
}
