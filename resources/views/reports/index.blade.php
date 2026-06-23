@extends('layouts.main-body-structer')
@section('page-title') التقارير @endsection
@section('content')
    <div class="row">
        @foreach ([
            'مرضى اليوم' => $stats['todayPatients'],
            'مواعيد اليوم' => $stats['todayAppointments'],
            'زيارات اليوم' => $stats['todayVisits'],
            'إيراد اليوم' => number_format($stats['dailyRevenue'], 2),
            'إيراد الشهر' => number_format($stats['monthlyRevenue'], 2),
            'فواتير غير مدفوعة' => $stats['unpaidInvoices'],
            'طلبات مختبر قيد التنفيذ' => $stats['pendingOrders'],
            'أدوية ناقصة' => $stats['lowStockMedicines'],
        ] as $label => $value)
            <div class="col-xl-3 col-md-6"><div class="card custom-card"><div class="card-body"><p class="text-muted mb-1">{{ $label }}</p><h3 class="mb-0">{{ $value }}</h3></div></div></div>
        @endforeach
    </div>
@endsection
