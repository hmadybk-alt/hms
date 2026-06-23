@extends('layouts.main-body-structer')
@section('page-title') الوصفات الطبية @endsection
@section('content')
    <x-card title="الوصفات الطبية">
        <x-slot name="body">
            <div class="table-responsive"><table class="table table-hover text-nowrap"><thead><tr><th>الرقم</th><th>التاريخ</th><th>المريض</th><th>الطبيب</th><th>عدد الأدوية</th><th>الحالة</th></tr></thead><tbody>
                @forelse ($prescriptions as $prescription)
                    <tr><td>{{ $prescription->number }}</td><td>{{ $prescription->prescribed_at->format('Y-m-d') }}</td><td>{{ $prescription->patient->name }}</td><td>{{ $prescription->doctor->name }}</td><td>{{ $prescription->items->count() }}</td><td><span class="badge bg-primary-transparent">{{ $prescription->status }}</span></td></tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">لا توجد وصفات طبية بعد.</td></tr>
                @endforelse
            </tbody></table></div>{{ $prescriptions->links() }}
        </x-slot>
    </x-card>
@endsection
