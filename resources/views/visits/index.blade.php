@extends('layouts.main-body-structer')
@section('page-title') الزيارات الطبية @endsection
@section('content')
    <x-card title="سجل الزيارات">
        <x-slot name="action"><a href="{{ route('visits.create') }}" class="btn btn-primary btn-sm"><i class="ri-add-line"></i> تسجيل زيارة</a></x-slot>
        <x-slot name="body">
            <div class="table-responsive"><table class="table table-hover text-nowrap"><thead><tr><th>التاريخ</th><th>المريض</th><th>الطبيب</th><th>التشخيص</th><th>متابعة</th><th>الإجراء</th></tr></thead><tbody>
                @forelse ($visits as $visit)
                    <tr><td>{{ $visit->visited_at->format('Y-m-d H:i') }}</td><td>{{ $visit->patient->name }}</td><td>{{ $visit->doctor->name }}</td><td>{{ str($visit->diagnosis)->limit(45) ?: '-' }}</td><td>{{ $visit->follow_up_date?->format('Y-m-d') ?? '-' }}</td><td><a href="{{ route('visits.show', $visit) }}" class="btn btn-sm btn-info-transparent"><i class="ri-eye-line"></i></a> <a href="{{ route('visits.edit', $visit) }}" class="btn btn-sm btn-warning-transparent"><i class="ri-edit-line"></i></a></td></tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">لا توجد زيارات.</td></tr>
                @endforelse
            </tbody></table></div>{{ $visits->links() }}
        </x-slot>
    </x-card>
@endsection
