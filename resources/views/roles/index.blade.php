@extends('layouts.main-body-structer')

@section('page-title')
    الأدوار والصلاحيات
@endsection

@section('content')
    <x-card title="الأدوار">
        <x-slot name="action">
            <a href="{{ route('roles.create') }}" class="btn btn-primary btn-sm">
                <i class="ri-add-line"></i> إضافة دور
            </a>
        </x-slot>
        <x-slot name="body">
            <div class="table-responsive">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>الدور</th>
                            <th>المعرّف</th>
                            <th>الصلاحيات</th>
                            <th>المستخدمون</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr>
                                <td>{{ $role->display_name }}</td>
                                <td>{{ $role->name }}</td>
                                <td>{{ $role->permissions_count }}</td>
                                <td>{{ $role->users_count }}</td>
                                <td>
                                    <a href="{{ route('roles.show', $role) }}" class="btn btn-sm btn-info-transparent"><i class="ri-eye-line"></i></a>
                                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-warning-transparent"><i class="ri-edit-line"></i></a>
                                    @unless ($role->is_system)
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">لا توجد أدوار بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $roles->links() }}
        </x-slot>
    </x-card>
@endsection
