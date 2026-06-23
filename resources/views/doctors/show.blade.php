@extends('layouts.main-body-structer')

@section('page-title')
    ملف الطبيب
@endsection

@section('content')
    <x-card title="{{ $doctor->name }}">
        <x-slot name="body">
            <div class="row">
                <div class="col-md-3"><strong>الكود:</strong> {{ $doctor->code }}</div>
                <div class="col-md-3"><strong>التخصص:</strong> {{ $doctor->specialty }}</div>
                <div class="col-md-3"><strong>القسم:</strong> {{ $doctor->section->name }}</div>
                <div class="col-md-3"><strong>الفرع:</strong> {{ $doctor->branch->name }}</div>
            </div>
            <hr>
            <p class="text-muted">{{ $doctor->bio ?? 'لا توجد نبذة مسجلة.' }}</p>
            <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-warning btn-sm"><i class="ri-edit-line"></i> تعديل</a>
        </x-slot>
    </x-card>
@endsection
