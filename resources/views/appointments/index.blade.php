@extends('layouts.main-body-structer')
@section('page-title') المواعيد @endsection
@section('content')
    <x-card title="جدول المواعيد">
        <x-slot name="action"><a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm"><i class="ri-add-line"></i> حجز موعد</a></x-slot>
        <x-slot name="body">
            <div class="table-responsive"><table class="table table-hover text-nowrap"><thead><tr><th>التاريخ</th><th>المريض</th><th>الطبيب</th><th>الفرع</th><th>النوع</th><th>قيمة الحجز</th><th>المدفوع</th><th>المتبقي</th><th>الدفع</th><th>الحالة</th><th>الإجراء</th></tr></thead><tbody>
                @forelse ($appointments as $appointment)
                    <tr><td>{{ $appointment->starts_at->format('Y-m-d H:i') }}</td><td>{{ $appointment->patient->name }}</td><td>{{ $appointment->doctor->name }}</td><td>{{ $appointment->branch->name }}</td><td>{{ __('clinic.types.' . $appointment->type) }}</td><td>{{ number_format($appointment->booking_fee, 2) }}</td><td>{{ number_format($appointment->paid_amount, 2) }}</td><td>{{ number_format($appointment->balance(), 2) }}</td><td><span class="badge bg-warning-transparent">{{ __('clinic.statuses.' . $appointment->payment_status) }}</span></td><td><span class="badge bg-primary-transparent">{{ __('clinic.statuses.' . $appointment->status) }}</span></td><td><a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-info-transparent"><i class="ri-eye-line"></i></a> <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-warning-transparent"><i class="ri-edit-line"></i></a></td></tr>
                @empty
                    <tr><td colspan="11" class="text-center text-muted py-4">لا توجد مواعيد.</td></tr>
                @endforelse
            </tbody></table></div>{{ $appointments->links() }}
        </x-slot>
    </x-card>
@endsection
