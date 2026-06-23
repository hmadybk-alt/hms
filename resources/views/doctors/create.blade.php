@extends('layouts.main-body-structer')

@section('page-title')
    إضافة طبيب
@endsection

@section('scripts')
    <script src="{{ asset('assets/js/doctor-form.js') }}"></script>
@endsection

@section('content')
    <x-card title="طبيب جديد">
        <x-slot name="body">
            <form action="{{ route('doctors.store') }}" method="POST">@include('doctors._form')</form>
        </x-slot>
    </x-card>
@endsection
