@csrf

@php
    $appointmentTypes = [
        'consultation' => ['label' => __('clinic.types.consultation'), 'hint' => 'كشف أول أو مراجعة عامة مع الطبيب.'],
        'follow_up' => ['label' => __('clinic.types.follow_up'), 'hint' => 'زيارة متابعة لحالة مسجلة سابقاً.'],
        'procedure' => ['label' => __('clinic.types.procedure'), 'hint' => 'إجراء طبي داخل العيادة.'],
        'emergency' => ['label' => __('clinic.types.emergency'), 'hint' => 'حالة عاجلة تحتاج أولوية في الجدول.'],
    ];

    $appointmentStatuses = [
        'scheduled' => ['label' => __('clinic.statuses.scheduled'), 'hint' => 'الموعد مسجل ولم يتم تأكيده بعد.'],
        'confirmed' => ['label' => __('clinic.statuses.confirmed'), 'hint' => 'تم تأكيد الحضور مع المريض.'],
        'checked_in' => ['label' => __('clinic.statuses.checked_in'), 'hint' => 'المريض وصل إلى العيادة.'],
        'completed' => ['label' => __('clinic.statuses.completed'), 'hint' => 'تمت الزيارة بنجاح.'],
        'cancelled' => ['label' => __('clinic.statuses.cancelled'), 'hint' => 'تم إلغاء الموعد.'],
        'no_show' => ['label' => __('clinic.statuses.no_show'), 'hint' => 'لم يحضر المريض للموعد.'],
    ];

    $paymentStatuses = [
        'unpaid' => 'غير مدفوع',
        'partial' => 'مدفوع جزئياً',
        'paid' => 'مدفوع',
        'refunded' => 'مسترد',
    ];

    $paymentMethods = [
        'cash' => __('clinic.payment_methods.cash'),
        'card' => __('clinic.payment_methods.card'),
        'bank_transfer' => __('clinic.payment_methods.bank_transfer'),
        'insurance' => __('clinic.payment_methods.insurance'),
        'other' => __('clinic.payment_methods.other'),
    ];

    $selectedType = old('type', $appointment?->type ?? 'consultation');
    $selectedStatus = old('status', $appointment?->status ?? 'scheduled');
    $selectedPaymentStatus = old('payment_status', $appointment?->payment_status ?? 'unpaid');
@endphp

<div class="row">
    <div class="col-md-4">
        <div class="form-floating mb-3">
            <select name="patient_id" class="form-select" required>
                <option value="">اختر المريض</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}" @selected(old('patient_id', $appointment?->patient_id) == $patient->id)>
                        {{ $patient->name }} - {{ $patient->medical_number }}
                    </option>
                @endforeach
            </select>
            <label>المريض</label>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-floating mb-3">
            <select name="doctor_id" class="form-select" required>
                <option value="">اختر الطبيب</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(old('doctor_id', $appointment?->doctor_id) == $doctor->id)>
                        {{ $doctor->name }} - {{ $doctor->specialty }}
                    </option>
                @endforeach
            </select>
            <label>الطبيب</label>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-floating mb-3">
            <select name="branch_id" class="form-select" required>
                <option value="">اختر الفرع</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(old('branch_id', $appointment?->branch_id) == $branch->id)>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
            <label>الفرع</label>
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-floating mb-3">
            <input type="datetime-local" name="starts_at" class="form-control"
                value="{{ old('starts_at', $appointment?->starts_at?->format('Y-m-d\TH:i')) }}" required>
            <label>وقت الموعد</label>
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-floating mb-3">
            <input type="number" name="duration_minutes" class="form-control"
                value="{{ old('duration_minutes', $appointment?->duration_minutes ?? 30) }}" required>
            <label>المدة بالدقائق</label>
        </div>
    </div>

    <div class="col-12">
        <div class="border rounded p-3 mb-3">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                <h6 class="mb-0">بيانات التحصيل</h6>
                <span class="badge bg-warning-transparent">الحجز له قيمة مالية</span>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-floating mb-3">
                        <input type="number" step="0.01" min="0" name="booking_fee" class="form-control"
                            value="{{ old('booking_fee', $appointment?->booking_fee ?? 0) }}" required>
                        <label>قيمة الحجز</label>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-floating mb-3">
                        <input type="number" step="0.01" min="0" name="paid_amount" class="form-control"
                            value="{{ old('paid_amount', $appointment?->paid_amount ?? 0) }}" required>
                        <label>المدفوع الآن</label>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-floating mb-3">
                        <select name="payment_status" class="form-select" required>
                            @foreach ($paymentStatuses as $status => $label)
                                <option value="{{ $status }}" @selected($selectedPaymentStatus === $status)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <label>حالة الدفع</label>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-floating mb-3">
                        <select name="payment_method" class="form-select">
                            <option value="">اختر طريقة الدفع</option>
                            @foreach ($paymentMethods as $method => $label)
                                <option value="{{ $method }}" @selected(old('payment_method', $appointment?->payment_method) === $method)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <label>طريقة الدفع</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" name="payment_reference" class="form-control"
                            value="{{ old('payment_reference', $appointment?->payment_reference) }}" placeholder="رقم العملية">
                        <label>رقم مرجعي للدفع</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="mb-3">
            <div class="form-floating">
                <select name="type" class="form-select" required>
                    @foreach ($appointmentTypes as $type => $details)
                        <option value="{{ $type }}" @selected($selectedType === $type)>
                            {{ $details['label'] }} - {{ $details['hint'] }}
                        </option>
                    @endforeach
                </select>
                <label>نوع الموعد</label>
            </div>
            <div class="form-text">{{ $appointmentTypes[$selectedType]['hint'] ?? 'اختر نوع الموعد المناسب.' }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="mb-3">
            <div class="form-floating">
                <select name="status" class="form-select" required>
                    @foreach ($appointmentStatuses as $status => $details)
                        <option value="{{ $status }}" @selected($selectedStatus === $status)>
                            {{ $details['label'] }} - {{ $details['hint'] }}
                        </option>
                    @endforeach
                </select>
                <label>الحالة</label>
            </div>
            <div class="form-text">{{ $appointmentStatuses[$selectedStatus]['hint'] ?? 'اختر حالة الموعد الحالية.' }}</div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating mb-3">
            <textarea name="reason" class="form-control" style="height: 100px" placeholder="سبب الزيارة">{{ old('reason', $appointment?->reason) }}</textarea>
            <label>سبب الزيارة</label>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating mb-3">
            <textarea name="notes" class="form-control" style="height: 100px" placeholder="ملاحظات">{{ old('notes', $appointment?->notes) }}</textarea>
            <label>ملاحظات</label>
        </div>
    </div>
</div>

<button class="btn btn-primary"><i class="ri-save-line"></i> حفظ الموعد</button>
<a href="{{ route('appointments.index') }}" class="btn btn-light">رجوع</a>
