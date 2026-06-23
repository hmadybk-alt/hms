@extends('layouts.main-body-structer')
@section('page-title') تفاصيل مسير الراتب @endsection
@section('content')
    <x-card title="راتب {{ $payroll->employee->name }} عن {{ $payroll->period_month->format('Y-m') }}">
        <x-slot name="body">
            <div class="row g-3">
                <div class="col-md-4"><strong>الموظف:</strong> {{ $payroll->employee->name }}</div>
                <div class="col-md-4"><strong>الشهر:</strong> {{ $payroll->period_month->format('Y-m') }}</div>
                <div class="col-md-4"><strong>الحالة:</strong> {{ __('clinic.statuses.' . $payroll->status) }}</div>
                <div class="col-md-3"><strong>الراتب الأساسي:</strong> {{ number_format($payroll->basic_salary, 2) }}</div>
                <div class="col-md-3"><strong>البدلات:</strong> {{ number_format($payroll->allowances, 2) }}</div>
                <div class="col-md-3"><strong>الخصومات:</strong> {{ number_format($payroll->deductions, 2) }}</div>
                <div class="col-md-3"><strong>الصافي:</strong> {{ number_format($payroll->netSalary(), 2) }}</div>
                <div class="col-md-3"><strong>المدفوع:</strong> {{ number_format($payroll->paid_amount, 2) }}</div>
                <div class="col-md-3"><strong>المتبقي:</strong> {{ number_format($payroll->balance(), 2) }}</div>
                <div class="col-md-3"><strong>طريقة الدفع:</strong> {{ $payroll->payment_method ? __('clinic.payment_methods.' . $payroll->payment_method) : '-' }}</div>
                <div class="col-md-3"><strong>تاريخ الدفع:</strong> {{ $payroll->paid_at?->format('Y-m-d H:i') ?? '-' }}</div>
                <div class="col-md-12"><strong>ملاحظات:</strong> {{ $payroll->notes ?? '-' }}</div>
            </div>
        </x-slot>
    </x-card>
@endsection
