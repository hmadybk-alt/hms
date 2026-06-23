@extends('layouts.main-body-structer')

@section('page-title')
    ملف المريض
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-4">
            <x-card title="{{ $patient->name }}">
                <x-slot name="body">
                    <p><strong>رقم الملف:</strong> {{ $patient->medical_number }}</p>
                    <p><strong>الهاتف:</strong> {{ $patient->phone }}</p>
                    <p><strong>الجنس:</strong> {{ __('clinic.genders.' . $patient->gender) }}</p>
                    <p><strong>فصيلة الدم:</strong> {{ $patient->blood_type ?? '-' }}</p>
                    <p><strong>الحالة:</strong> {{ __('clinic.statuses.' . $patient->status) }}</p>
                    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning btn-sm"><i class="ri-edit-line"></i> تعديل</a>
                </x-slot>
            </x-card>
        </div>
        <div class="col-xl-8">
            <x-card title="السجل الطبي المختصر">
                <x-slot name="body">
                    <h6>الحساسيات</h6>
                    <p class="text-muted">{{ $patient->allergies ?? 'لا توجد بيانات.' }}</p>
                    <h6>التاريخ المرضي</h6>
                    <p class="text-muted">{{ $patient->medical_history ?? 'لا توجد بيانات.' }}</p>
                    <div class="row text-center mt-4">
                        <div class="col-md-4"><h4>{{ $patient->appointments->count() }}</h4><span class="text-muted">المواعيد</span></div>
                        <div class="col-md-4"><h4>{{ $patient->visits->count() }}</h4><span class="text-muted">الزيارات</span></div>
                        <div class="col-md-4"><h4>{{ $patient->invoices->count() }}</h4><span class="text-muted">الفواتير</span></div>
                    </div>
                </x-slot>
            </x-card>
        </div>
    </div>
@endsection
