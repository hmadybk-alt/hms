@extends('layouts.main-body-structer')

@section('page-title')
    تعديل طبيب
@endsection

@section('scripts')
    <script src="{{ asset('assets/js/doctor-form.js') }}"></script>
@endsection

@section('content')
    <x-card title="تعديل بيانات الطبيب">
        <x-slot name="body">
            <form action="{{ route('doctors.update', $doctor) }}" method="POST">@method('PUT') @include('doctors._form')</form>
        </x-slot>
    </x-card>
@endsection
