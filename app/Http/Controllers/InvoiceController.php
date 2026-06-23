<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('patient')
            ->latest('issued_at')
            ->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        return view('invoices.create', $this->formData());
    }

    public function store(Request $request)
    {
        Invoice::create($this->validatedData($request));

        return redirect()->route('invoices.index')->with('success', 'تم إنشاء الفاتورة بنجاح.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'visit.doctor']);

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        return view('invoices.edit', $this->formData($invoice));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $invoice->update($this->validatedData($request, $invoice));

        return redirect()->route('invoices.index')->with('success', 'تم تحديث الفاتورة بنجاح.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'تم حذف الفاتورة بنجاح.');
    }

    private function formData(?Invoice $invoice = null): array
    {
        return [
            'invoice' => $invoice,
            'patients' => Patient::active()->orderBy('name')->get(),
            'visits' => Visit::with('patient')->latest('visited_at')->limit(100)->get(),
        ];
    }

    private function validatedData(Request $request, ?Invoice $invoice = null): array
    {
        $patient = Patient::query()->findOrFail($request->integer('patient_id'));
        $request->merge(['branch_id' => $patient->branch_id]);
        $branchId = (int) $patient->branch_id;

        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'patient_id' => ['required', Rule::exists('patients', 'id')->where('branch_id', $branchId)],
            'visit_id' => ['nullable', Rule::exists('visits', 'id')->where(fn ($query) => $query->where('branch_id', $branchId)->where('patient_id', $request->integer('patient_id')))],
            'number' => ['required', 'string', 'max:40', Rule::unique('invoices')->ignore($invoice?->id)],
            'issued_at' => ['required', 'date'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'discount' => ['required', 'numeric', 'min:0'],
            'tax' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,unpaid,partial,paid,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['total'] = max(0, $validated['subtotal'] - $validated['discount'] + $validated['tax']);

        return $validated;
    }
}
