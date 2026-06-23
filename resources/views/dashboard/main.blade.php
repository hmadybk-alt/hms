@extends('layouts.main-body-structer')

@section('page-title')
    لوحة قيادة العيادة
@endsection

@section('content')
    @php
        $currentUser = auth()->user();
        $canManageAppointments = $currentUser?->hasPermission('appointments.manage');
        $canManageVisits = $currentUser?->hasPermission('visits.manage');
    @endphp

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">إجمالي المرضى</p>
                        <h3 class="mb-0">{{ number_format($stats['patients']) }}</h3>
                    </div>
                    <span class="avatar avatar-lg bg-primary-transparent"><i class="bi bi-person-vcard fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">الأطباء النشطون</p>
                        <h3 class="mb-0">{{ number_format($stats['doctors']) }}</h3>
                    </div>
                    <span class="avatar avatar-lg bg-success-transparent"><i class="bi bi-heart-pulse fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">مواعيد اليوم</p>
                        <h3 class="mb-0">{{ number_format($stats['todayAppointments']) }}</h3>
                    </div>
                    <span class="avatar avatar-lg bg-info-transparent"><i class="bi bi-calendar2-check fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">تحصيل حجوزات اليوم</p>
                        <h3 class="mb-0">{{ number_format($stats['todayBookingRevenue'], 2) }}</h3>
                    </div>
                    <span class="avatar avatar-lg bg-warning-transparent"><i class="bi bi-cash-coin fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="card custom-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">طلبات المختبر والأشعة المعلقة</p>
                        <h3 class="mb-0">{{ number_format($stats['pendingMedicalOrders']) }}</h3>
                    </div>
                    <span class="avatar avatar-lg bg-secondary-transparent"><i class="bi bi-clipboard2-pulse fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card custom-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">أدوية ناقصة</p>
                        <h3 class="mb-0">{{ number_format($stats['lowStockMedicines']) }}</h3>
                    </div>
                    <span class="avatar avatar-lg bg-danger-transparent"><i class="bi bi-capsule fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card custom-card">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">أدوية قريبة الانتهاء</p>
                        <h3 class="mb-0">{{ number_format($stats['expiringMedicines']) }}</h3>
                    </div>
                    <span class="avatar avatar-lg bg-warning-transparent"><i class="bi bi-hourglass-split fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-7">
            <x-card title="جدول اليوم">
                @if ($canManageAppointments)
                <x-slot name="action">
                    <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">
                        <i class="ri-add-line"></i> حجز موعد
                    </a>
                </x-slot>
                @endif
                <x-slot name="body">
                    <div class="table-responsive">
                        <table class="table table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>الوقت</th>
                                    <th>المريض</th>
                                    <th>الطبيب</th>
                                    <th>قيمة الحجز</th>
                                    <th>الدفع</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($appointments as $appointment)
                                    <tr>
                                        <td>{{ $appointment->starts_at->format('H:i') }}</td>
                                        <td>{{ $appointment->patient->name }}</td>
                                        <td>{{ $appointment->doctor->name }}</td>
                                        <td>{{ number_format($appointment->booking_fee, 2) }}</td>
                                        <td><span class="badge bg-warning-transparent">{{ __('clinic.statuses.' . $appointment->payment_status) }}</span></td>
                                        <td><span class="badge bg-primary-transparent">{{ __('clinic.statuses.' . $appointment->status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">لا توجد مواعيد لهذا اليوم.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-slot>
            </x-card>
        </div>
        <div class="col-xl-5">
            <x-card title="آخر الزيارات الطبية">
                <x-slot name="body">
                    @forelse ($recentVisits as $visit)
                        <div class="d-flex align-items-start justify-content-between border-bottom pb-3 mb-3">
                            <div>
                                <h6 class="mb-1">{{ $visit->patient->name }}</h6>
                                <p class="text-muted mb-0">{{ $visit->doctor->name }} - {{ $visit->visited_at->format('Y-m-d H:i') }}</p>
                            </div>
                            @if ($canManageVisits)
                            <a href="{{ route('visits.show', $visit) }}" class="btn btn-sm btn-info-transparent">
                                <i class="ri-eye-line"></i>
                            </a>
                            @endif
                        </div>
                    @empty
                        <p class="text-center text-muted py-4 mb-0">لا توجد زيارات مسجلة بعد.</p>
                    @endforelse
                </x-slot>
            </x-card>
        </div>
    </div>
@endsection
