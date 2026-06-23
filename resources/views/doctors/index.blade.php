@extends('layouts.main-body-structer')

@section('page-title')
    الأطباء
@endsection

@section('content')
    <x-card title="قائمة الأطباء">
        <x-slot name="action"><a href="{{ route('doctors.create') }}" class="btn btn-primary btn-sm"><i class="ri-add-line"></i> إضافة طبيب</a></x-slot>
        <x-slot name="body">
            <div class="table-responsive">
                <table class="table table-hover text-nowrap">
                    <thead><tr><th>الكود</th><th>الطبيب</th><th>التخصص</th><th>القسم</th><th>الفرع</th><th>الكشف</th><th>الحالة</th><th>الإجراء</th></tr></thead>
                    <tbody>
                        @forelse ($doctors as $doctor)
                            <tr>
                                <td>{{ $doctor->code }}</td><td>{{ $doctor->name }}</td><td>{{ $doctor->specialty }}</td>
                                <td>{{ $doctor->section->name }}</td><td>{{ $doctor->branch->name }}</td>
                                <td>{{ number_format($doctor->consultation_fee, 2) }}</td>
                                <td><span class="badge bg-{{ $doctor->isActive() ? 'success' : 'secondary' }}-transparent">{{ __('clinic.statuses.' . $doctor->status) }}</span></td>
                                <td><a href="{{ route('doctors.show', $doctor) }}" class="btn btn-sm btn-info-transparent"><i class="ri-eye-line"></i></a> <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-sm btn-warning-transparent"><i class="ri-edit-line"></i></a></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">لا توجد بيانات أطباء.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $doctors->links() }}
        </x-slot>
    </x-card>
@endsection
