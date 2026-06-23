<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with(['branch', 'section'])
            ->when(request('search'), function ($query, string $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create', $this->formData());
    }

    public function store(Request $request)
    {
        Doctor::create($this->validatedData($request));

        return redirect()->route('doctors.index')->with('success', 'تم إضافة الطبيب بنجاح.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['branch', 'section', 'appointments.patient', 'visits.patient']);

        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', $this->formData($doctor));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $doctor->update($this->validatedData($request, $doctor));

        return redirect()->route('doctors.index')->with('success', 'تم تحديث بيانات الطبيب بنجاح.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'تم حذف الطبيب بنجاح.');
    }

    private function formData(?Doctor $doctor = null): array
    {
        return [
            'doctor' => $doctor,
            'branches' => Branch::active()->when(! request()->user()->isSuperAdmin(), fn ($query) => $query->whereKey(request()->user()->effectiveBranchId()))->orderBy('name')->get(),
            'sections' => Section::with('branch')->active()->orderBy('branch_id')->orderBy('name')->get(),
        ];
    }

    private function validatedData(Request $request, ?Doctor $doctor = null): array
    {
        if (! $request->user()->isSuperAdmin()) {
            $request->merge(['branch_id' => $request->user()->effectiveBranchId()]);
        }

        return $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'section_id' => ['required', Rule::exists('sections', 'id')->where('branch_id', $request->integer('branch_id'))],
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:30', Rule::unique('doctors')->ignore($doctor?->id)],
            'specialty' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'gender' => ['nullable', 'in:male,female'],
            'consultation_fee' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'bio' => ['nullable', 'string'],
        ]);
    }
}
