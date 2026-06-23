@extends('layouts.main-body-structer')
@section('page-title') تفاصيل الموعد @endsection
@section('content')
    <x-card title="موعد {{ $appointment->patient->name }}">
        <x-slot name="body">
            <div class="row g-3">
                <div class="col-md-3"><strong>التاريخ:</strong> {{ $appointment->starts_at->format('Y-m-d H:i') }}</div>
                <div class="col-md-3"><strong>الطبيب:</strong> {{ $appointment->doctor->name }}</div>
                <div class="col-md-3"><strong>الفرع:</strong> {{ $appointment->branch->name }}</div>
                <div class="col-md-3"><strong>الحالة:</strong> {{ __('clinic.statuses.' . $appointment->status) }}</div>
                <div class="col-md-3"><strong>قيمة الحجز:</strong> {{ number_format($appointment->booking_fee, 2) }}</div>
                <div class="col-md-3"><strong>المدفوع:</strong> {{ number_format($appointment->paid_amount, 2) }}</div>
                <div class="col-md-3"><strong>المتبقي:</strong> {{ number_format($appointment->balance(), 2) }}</div>
                <div class="col-md-3"><strong>حالة الدفع:</strong> {{ __('clinic.statuses.' . $appointment->payment_status) }}</div>
                <div class="col-md-3"><strong>طريقة الدفع:</strong> {{ $appointment->payment_method ? __('clinic.payment_methods.' . $appointment->payment_method) : '-' }}</div>
                <div class="col-md-3"><strong>رقم مرجعي:</strong> {{ $appointment->payment_reference ?? '-' }}</div>
                <div class="col-12"><strong>سبب الزيارة:</strong> {{ $appointment->reason ?? '-' }}</div>
            </div>
        </x-slot>
    </x-card>
@endsection
