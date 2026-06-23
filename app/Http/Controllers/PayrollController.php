<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PayrollController extends Controller
{
    public function index(): View
    {
        $payrolls = Payroll::with(['employee', 'payer'])
            ->latest('period_month')
            ->latest()
            ->paginate(15);

        return view('payrolls.index', compact('payrolls'));
    }

    public function create(): View
    {
        return view('payrolls.create', $this->formData());
    }

    public function store(Request $request)
    {
        Payroll::create($this->validatedData($request));

        return redirect()->route('payrolls.index')->with('success', 'تم إنشاء مسير الراتب بنجاح.');
    }

    public function show(Payroll $payroll): View
    {
        $payroll->load(['employee', 'payer']);

        return view('payrolls.show', compact('payroll'));
    }

    public function edit(Payroll $payroll): View
    {
        return view('payrolls.edit', $this->formData($payroll));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $payroll->update($this->validatedData($request, $payroll));

        return redirect()->route('payrolls.index')->with('success', 'تم تحديث مسير الراتب بنجاح.');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();

        return redirect()->route('payrolls.index')->with('success', 'تم حذف مسير الراتب بنجاح.');
    }

    private function formData(?Payroll $payroll = null): array
    {
        $employees = User::query()
            ->when(! request()->user()->isSuperAdmin(), fn ($query) => $query->forBranch(request()->user()->effectiveBranchId()))
            ->orderBy('name')->get();

        return [
            'payroll' => $payroll,
            'employees' => $employees,
        ];
    }

    private function validatedData(Request $request, ?Payroll $payroll = null): array
    {
        if ($request->filled('period_month') && strtotime((string) $request->input('period_month')) !== false) {
            $request->merge([
                'period_month' => Carbon::parse($request->input('period_month'))->startOfMonth()->toDateString(),
            ]);
        }

        $employee = User::with('doctor')->findOrFail($request->integer('employee_id'));
        $branchId = $employee->effectiveBranchId();

        if ($branchId === null || ! $request->user()->canAccessBranch($branchId)) {
            abort(404);
        }

        $request->merge(['branch_id' => $branchId]);
        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'employee_id' => ['required', 'exists:users,id'],
            'period_month' => [
                'required',
                'date',
                Rule::unique('payrolls')
                    ->where('employee_id', $request->integer('employee_id'))
                    ->ignore($payroll?->id),
            ],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowances' => ['required', 'numeric', 'min:0'],
            'deductions' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'in:cash,card,bank_transfer,other'],
            'status' => ['required', 'in:pending,partial,paid,cancelled'],
            'paid_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['paid_by'] = $validated['paid_amount'] > 0 ? $request->user()->id : null;
        $validated['paid_at'] = $validated['paid_amount'] > 0
            ? ($validated['paid_at'] ?? now())
            : null;

        return $validated;
    }
}
