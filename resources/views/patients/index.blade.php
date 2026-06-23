@extends('layouts.main-body-structer')

@section('page-title')
    المرضى
@endsection

@section('content')
    <x-card title="قائمة المرضى">
        <x-slot name="action">
            <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm"><i class="ri-add-line"></i> إضافة مريض</a>
        </x-slot>
        <x-slot name="body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-10">
                    <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="بحث بالاسم أو رقم الملف أو الهاتف">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100"><i class="ri-search-line"></i> بحث</button>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>رقم الملف</th>
                            <th>المريض</th>
                            <th>الهاتف</th>
                            <th>الجنس</th>
                            <th>الحالة</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($patients as $patient)
                            <tr>
                                <td>{{ $patient->medical_number }}</td>
                                <td>{{ $patient->name }}</td>
                                <td>{{ $patient->phone }}</td>
                                <td>{{ __('clinic.genders.' . $patient->gender) }}</td>
                                <td><span class="badge bg-{{ $patient->isActive() ? 'success' : 'secondary' }}-transparent">{{ __('clinic.statuses.' . $patient->status) }}</span></td>
                                <td>
                                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-info-transparent"><i class="ri-eye-line"></i></a>
                                    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-warning-transparent"><i class="ri-edit-line"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">لا توجد بيانات مرضى.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $patients->links() }}
        </x-slot>
    </x-card>
@endsection
