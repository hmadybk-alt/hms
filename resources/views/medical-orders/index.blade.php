@extends('layouts.main-body-structer')
@section('page-title') المختبر والأشعة @endsection
@section('content')
    <div class="row">
        <div class="col-md-6"><div class="card custom-card"><div class="card-body"><p class="text-muted mb-1">طلبات قيد التنفيذ</p><h3 class="mb-0">{{ number_format($pendingCount) }}</h3></div></div></div>
        <div class="col-md-6"><div class="card custom-card"><div class="card-body"><p class="text-muted mb-1">طلبات مكتملة</p><h3 class="mb-0">{{ number_format($completedCount) }}</h3></div></div></div>
    </div>
    <x-card title="طلبات المختبر والأشعة">
        <x-slot name="body">
            <div class="table-responsive"><table class="table table-hover text-nowrap"><thead><tr><th>الرقم</th><th>النوع</th><th>الخدمة</th><th>المريض</th><th>الطبيب</th><th>الفرع</th><th>الحالة</th><th>تاريخ الطلب</th></tr></thead><tbody>
                @forelse ($orders as $order)
                    <tr><td>{{ $order->number }}</td><td>{{ $order->type }}</td><td>{{ $order->service_name }}</td><td>{{ $order->patient->name }}</td><td>{{ $order->doctor?->name ?? '-' }}</td><td>{{ $order->branch?->name ?? '-' }}</td><td><span class="badge bg-warning-transparent">{{ $order->status }}</span></td><td>{{ $order->requested_at->format('Y-m-d H:i') }}</td></tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">لا توجد طلبات مختبر أو أشعة بعد.</td></tr>
                @endforelse
            </tbody></table></div>{{ $orders->links() }}
        </x-slot>
    </x-card>
@endsection
