@csrf
<div class="row">
    <div class="col-md-4"><div class="form-floating mb-3"><select name="patient_id" class="form-control" required><option value="">اختر المريض</option>@foreach ($patients as $patient)<option value="{{ $patient->id }}" @selected(old('patient_id', $invoice?->patient_id) == $patient->id)>{{ $patient->name }}</option>@endforeach</select><label>المريض</label></div></div>
    <div class="col-md-4"><div class="form-floating mb-3"><select name="visit_id" class="form-control"><option value="">بدون زيارة مرتبطة</option>@foreach ($visits as $visit)<option value="{{ $visit->id }}" @selected(old('visit_id', $invoice?->visit_id) == $visit->id)>{{ $visit->visited_at->format('Y-m-d') }} - {{ $visit->patient->name }}</option>@endforeach</select><label>الزيارة</label></div></div>
    <div class="col-md-4"><div class="form-floating mb-3"><input name="number" class="form-control" value="{{ old('number', $invoice?->number ?? 'INV-' . now()->format('Ymd-His')) }}" required><label>رقم الفاتورة</label></div></div>
    <div class="col-md-3"><div class="form-floating mb-3"><input type="date" name="issued_at" class="form-control" value="{{ old('issued_at', $invoice?->issued_at?->format('Y-m-d') ?? today()->format('Y-m-d')) }}" required><label>تاريخ الإصدار</label></div></div>
    <div class="col-md-2"><div class="form-floating mb-3"><input type="number" step="0.01" name="subtotal" class="form-control" value="{{ old('subtotal', $invoice?->subtotal ?? 0) }}" required><label>الإجمالي الفرعي</label></div></div>
    <div class="col-md-2"><div class="form-floating mb-3"><input type="number" step="0.01" name="discount" class="form-control" value="{{ old('discount', $invoice?->discount ?? 0) }}" required><label>الخصم</label></div></div>
    <div class="col-md-2"><div class="form-floating mb-3"><input type="number" step="0.01" name="tax" class="form-control" value="{{ old('tax', $invoice?->tax ?? 0) }}" required><label>الضريبة</label></div></div>
    <div class="col-md-3"><div class="form-floating mb-3"><input type="number" step="0.01" name="paid_amount" class="form-control" value="{{ old('paid_amount', $invoice?->paid_amount ?? 0) }}" required><label>المدفوع</label></div></div>
    <div class="col-md-4"><div class="form-floating mb-3"><select name="status" class="form-control" required>@foreach (['draft', 'unpaid', 'partial', 'paid', 'cancelled'] as $status)<option value="{{ $status }}" @selected(old('status', $invoice?->status ?? 'unpaid') === $status)>{{ __('clinic.statuses.' . $status) }}</option>@endforeach</select><label>الحالة</label></div></div>
    <div class="col-md-8"><div class="form-floating mb-3"><textarea name="notes" class="form-control" style="height: 90px" placeholder="ملاحظات">{{ old('notes', $invoice?->notes) }}</textarea><label>ملاحظات</label></div></div>
</div>
<button class="btn btn-primary"><i class="ri-save-line"></i> حفظ الفاتورة</button>
<a href="{{ route('invoices.index') }}" class="btn btn-light">رجوع</a>
