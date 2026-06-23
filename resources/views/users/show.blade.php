@extends('layouts.main-body-structer')

@section('page-title')
    عرض مستخدم
@endsection

@section('content')
    <x-card title="{{ $user->name }}">
        <x-slot name="body">
            <p><strong>البريد الإلكتروني:</strong> {{ $user->email }}</p>
            <p><strong>نوع الحساب:</strong> {{ $user->isSuperAdmin() ? 'سوبر يوزر' : 'مستخدم' }}</p>
            <p><strong>الفرع:</strong> {{ $user->branch?->name ?? $user->doctor?->branch?->name ?? 'غير مرتبط بفرع' }}</p>
            <h6 class="mt-4">الأدوار</h6>
            <div class="d-flex flex-wrap gap-2">
                @forelse ($user->roles as $role)
                    <span class="badge bg-primary-transparent">{{ $role->display_name }}</span>
                @empty
                    <span class="text-muted">لا توجد أدوار.</span>
                @endforelse
            </div>
        </x-slot>
    </x-card>
@endsection
