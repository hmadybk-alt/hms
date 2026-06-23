@extends('layouts.main-body-structer')

@section('page-title')
    عرض الدور
@endsection

@section('content')
    <x-card title="{{ $role->display_name }}">
        <x-slot name="body">
            <p><strong>المعرّف:</strong> {{ $role->name }}</p>
            <p><strong>الوصف:</strong> {{ $role->description ?? '-' }}</p>
            <h6 class="mt-4">الصلاحيات</h6>
            <div class="d-flex flex-wrap gap-2">
                @forelse ($role->permissions as $permission)
                    <span class="badge bg-primary-transparent">{{ $permission->display_name }}</span>
                @empty
                    <span class="text-muted">لا توجد صلاحيات.</span>
                @endforelse
            </div>
        </x-slot>
    </x-card>
@endsection
