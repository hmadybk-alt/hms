@extends('layouts.main-body-structer')
@section('page-title') تفاصيل الزيارة @endsection
@section('content')
    <x-card title="زيارة {{ $visit->patient->name }}">
        <x-slot name="body">
            <p><strong>الطبيب:</strong> {{ $visit->doctor->name }} | <strong>التاريخ:</strong> {{ $visit->visited_at->format('Y-m-d H:i') }}</p>
            <h6>الشكوى</h6><p class="text-muted">{{ $visit->chief_complaint ?? '-' }}</p>
            <h6>التشخيص</h6><p class="text-muted">{{ $visit->diagnosis ?? '-' }}</p>
            <h6>الخطة العلاجية</h6><p class="text-muted">{{ $visit->treatment_plan ?? '-' }}</p>
        </x-slot>
    </x-card>
@endsection
