@extends('layouts.main-body-structer')
@section('page-title') تفاصيل الفاتورة @endsection
@section('content')
    <x-card title="فاتورة {{ $invoice->number }}">
        <x-slot name="body">
            <div class="row g-3">
                <div class="col-md-4"><strong>المريض:</strong> {{ $invoice->patient->name }}</div>
                <div class="col-md-4"><strong>التاريخ:</strong> {{ $invoice->issued_at->format('Y-m-d') }}</div>
                <div class="col-md-4"><strong>الحالة:</strong> {{ __('clinic.statuses.' . $invoice->status) }}</div>
                <div class="col-md-3"><strong>الإجمالي الفرعي:</strong> {{ number_format($invoice->subtotal, 2) }}</div>
                <div class="col-md-3"><strong>الخصم:</strong> {{ number_format($invoice->discount, 2) }}</div>
                <div class="col-md-3"><strong>الضريبة:</strong> {{ number_format($invoice->tax, 2) }}</div>
                <div class="col-md-3"><strong>الإجمالي:</strong> {{ number_format($invoice->total, 2) }}</div>
            </div>
        </x-slot>
    </x-card>
@endsection
