@extends('layouts.main-body-structer')
@section('page-title') التأمين الطبي @endsection
@section('content')
    <div class="row">
        <div class="col-md-6"><div class="card custom-card"><div class="card-body"><p class="text-muted mb-1">وثائق نشطة</p><h3 class="mb-0">{{ number_format($activePolicies) }}</h3></div></div></div>
        <div class="col-md-6"><div class="card custom-card"><div class="card-body"><p class="text-muted mb-1">وثائق قريبة الانتهاء</p><h3 class="mb-0">{{ number_format($expiringPolicies) }}</h3></div></div></div>
    </div>
    <x-card title="شركات التأمين">
        <x-slot name="body">
            <div class="table-responsive"><table class="table table-hover text-nowrap"><thead><tr><th>الكود</th><th>الشركة</th><th>الهاتف</th><th>نسبة التغطية الافتراضية</th><th>عدد الوثائق</th><th>الحالة</th></tr></thead><tbody>
                @forelse ($companies as $company)
                    <tr><td>{{ $company->code }}</td><td>{{ $company->name }}</td><td>{{ $company->phone ?? '-' }}</td><td>{{ number_format($company->default_coverage_percentage, 2) }}%</td><td>{{ number_format($company->patient_insurances_count) }}</td><td><span class="badge bg-primary-transparent">{{ $company->status }}</span></td></tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">لا توجد شركات تأمين بعد.</td></tr>
                @endforelse
            </tbody></table></div>{{ $companies->links() }}
        </x-slot>
    </x-card>
@endsection
