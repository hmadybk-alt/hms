@extends('layouts.main-body-structer')
@section('page-title') الصيدلية والمخزون @endsection
@section('content')
    <div class="row">
        <div class="col-md-6"><div class="card custom-card"><div class="card-body"><p class="text-muted mb-1">أدوية ناقصة</p><h3 class="mb-0">{{ number_format($lowStockCount) }}</h3></div></div></div>
        <div class="col-md-6"><div class="card custom-card"><div class="card-body"><p class="text-muted mb-1">قريبة الانتهاء</p><h3 class="mb-0">{{ number_format($expiringSoonCount) }}</h3></div></div></div>
    </div>
    <x-card title="الصيدلية والمخزون">
        <x-slot name="body">
            <div class="table-responsive"><table class="table table-hover text-nowrap"><thead><tr><th>الكود</th><th>الدواء</th><th>الفرع</th><th>الكمية</th><th>حد الطلب</th><th>الصلاحية</th><th>سعر البيع</th><th>الحالة</th></tr></thead><tbody>
                @forelse ($medicines as $medicine)
                    <tr><td>{{ $medicine->code }}</td><td>{{ $medicine->name }}</td><td>{{ $medicine->branch?->name ?? '-' }}</td><td>{{ number_format($medicine->quantity) }}</td><td>{{ number_format($medicine->reorder_level) }}</td><td>{{ $medicine->expires_at?->format('Y-m-d') ?? '-' }}</td><td>{{ number_format($medicine->sale_price, 2) }}</td><td><span class="badge {{ $medicine->isLowStock() ? 'bg-danger-transparent' : 'bg-success-transparent' }}">{{ $medicine->isLowStock() ? 'نقص مخزون' : 'متوفر' }}</span></td></tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">لا توجد أدوية مسجلة بعد.</td></tr>
                @endforelse
            </tbody></table></div>{{ $medicines->links() }}
        </x-slot>
    </x-card>
@endsection
