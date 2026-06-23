@extends('layouts.main-body-structer')

@section('page-title')
    المستخدمون
@endsection

@section('content')
    <x-card title="قائمة المستخدمين">
        <x-slot name="action">
            <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
                <i class="ri-add-line"></i> إضافة مستخدم
            </a>
        </x-slot>
        <x-slot name="body">
            <div class="table-responsive">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>النوع</th>
                            <th>الفرع</th>
                            <th>الأدوار</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->isSuperAdmin())
                                        <span class="badge bg-danger-transparent">سوبر يوزر</span>
                                    @else
                                        <span class="badge bg-secondary-transparent">مستخدم</span>
                                    @endif
                                </td>
                                <td>{{ $user->branch?->name ?? $user->doctor?->branch?->name ?? 'غير مرتبط بفرع' }}</td>
                                <td>{{ $user->roles->pluck('display_name')->join('، ') ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-info-transparent"><i class="ri-eye-line"></i></a>
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning-transparent"><i class="ri-edit-line"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">لا يوجد مستخدمون.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $users->links() }}
        </x-slot>
    </x-card>
@endsection
