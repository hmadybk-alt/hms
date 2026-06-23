<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitController extends Controller
{
    public function index()
    {
        $visits = Visit::with(['patient', 'doctor'])
            ->latest('visited_at')
            ->paginate(15);

        return view('visits.index', compact('visits'));
    }

    public function create()
    {
        return view('visits.create', $this->formData());
    }

    public function store(Request $request)
    {
        Visit::create($this->validatedData($request));

        return redirect()->route('visits.index')->with('success', 'تم تسجيل الزيارة بنجاح.');
    }

    public function show(Visit $visit)
    {
        $visit->load(['patient', 'doctor', 'appointment', 'invoice']);

        return view('visits.show', compact('visit'));
    }

    public function edit(Visit $visit)
    {
        return view('visits.edit', $this->formData($visit));
    }

    public function update(Request $request, Visit $visit)
    {
        $visit->update($this->validatedData($request));

        return redirect()->route('visits.index')->with('success', 'تم تحديث الزيارة بنجاح.');
    }

    public function destroy(Visit $visit)
    {
        $visit->delete();

        return redirect()->route('visits.index')->with('success', 'تم حذف الزيارة بنجاح.');
    }

    private function formData(?Visit $visit = null): array
    {
        return [
            'visit' => $visit,
            'patients' => Patient::active()->orderBy('name')->get(),
            'doctors' => Doctor::active()->orderBy('name')->get(),
            'appointments' => Appointment::with('patient')->latest('starts_at')->limit(100)->get(),
        ];
    }

    private function validatedData(Request $request): array
    {
        $doctor = Doctor::query()->findOrFail($request->integer('doctor_id'));
        $request->merge(['branch_id' => $doctor->branch_id]);
        $branchId = (int) $doctor->branch_id;

        return $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'patient_id' => ['required', Rule::exists('patients', 'id')->where('branch_id', $branchId)],
            'doctor_id' => ['required', Rule::exists('doctors', 'id')->where('branch_id', $branchId)],
            'appointment_id' => ['nullable', Rule::exists('appointments', 'id')->where('branch_id', $branchId)],
            'visited_at' => ['required', 'date'],
            'chief_complaint' => ['nullable', 'string'],
            'diagnosis' => ['nullable', 'string'],
            'treatment_plan' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'follow_up_date' => ['nullable', 'date'],
        ]);
    }
}
