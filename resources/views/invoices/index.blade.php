@extends('layouts.main-body-structer')
@section('page-title') الفواتير @endsection
@section('content')
    <x-card title="قائمة الفواتير">
        <x-slot name="action"><a href="{{ route('invoices.create') }}" class="btn btn-primary btn-sm"><i class="ri-add-line"></i> فاتورة جديدة</a></x-slot>
        <x-slot name="body">
            <div class="table-responsive"><table class="table table-hover text-nowrap"><thead><tr><th>الرقم</th><th>التاريخ</th><th>المريض</th><th>الإجمالي</th><th>المدفوع</th><th>المتبقي</th><th>الحالة</th><th>الإجراء</th></tr></thead><tbody>
                @forelse ($invoices as $invoice)
                    <tr><td>{{ $invoice->number }}</td><td>{{ $invoice->issued_at->format('Y-m-d') }}</td><td>{{ $invoice->patient->name }}</td><td>{{ number_format($invoice->total, 2) }}</td><td>{{ number_format($invoice->paid_amount, 2) }}</td><td>{{ number_format($invoice->balance(), 2) }}</td><td><span class="badge bg-warning-transparent">{{ __('clinic.statuses.' . $invoice->status) }}</span></td><td><a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-info-transparent"><i class="ri-eye-line"></i></a> <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-warning-transparent"><i class="ri-edit-line"></i></a></td></tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">لا توجد فواتير.</td></tr>
                @endforelse
            </tbody></table></div>{{ $invoices->links() }}
        </x-slot>
    </x-card>
@endsection
