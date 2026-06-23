@extends('layouts.main-body-structer')
@section('page-title') رواتب الموظفين @endsection
@section('content')
    <x-card title="مسيرات رواتب الموظفين">
        <x-slot name="action"><a href="{{ route('payrolls.create') }}" class="btn btn-primary btn-sm"><i class="ri-add-line"></i> مسير جديد</a></x-slot>
        <x-slot name="body">
            <div class="table-responsive"><table class="table table-hover text-nowrap"><thead><tr><th>الموظف</th><th>الشهر</th><th>الصافي</th><th>المدفوع</th><th>المتبقي</th><th>طريقة الدفع</th><th>الحالة</th><th>الإجراء</th></tr></thead><tbody>
                @forelse ($payrolls as $payroll)
                    <tr><td>{{ $payroll->employee->name }}</td><td>{{ $payroll->period_month->format('Y-m') }}</td><td>{{ number_format($payroll->netSalary(), 2) }}</td><td>{{ number_format($payroll->paid_amount, 2) }}</td><td>{{ number_format($payroll->balance(), 2) }}</td><td>{{ $payroll->payment_method ? __('clinic.payment_methods.' . $payroll->payment_method) : '-' }}</td><td><span class="badge bg-primary-transparent">{{ __('clinic.statuses.' . $payroll->status) }}</span></td><td><a href="{{ route('payrolls.show', $payroll) }}" class="btn btn-sm btn-info-transparent"><i class="ri-eye-line"></i></a> <a href="{{ route('payrolls.edit', $payroll) }}" class="btn btn-sm btn-warning-transparent"><i class="ri-edit-line"></i></a></td></tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">لا توجد مسيرات رواتب.</td></tr>
                @endforelse
            </tbody></table></div>{{ $payrolls->links() }}
        </x-slot>
    </x-card>
@endsection
