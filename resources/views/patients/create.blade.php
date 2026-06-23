@extends('layouts.main-body-structer')

@section('page-title')
    إضافة مريض
@endsection

@section('content')
    <x-card title="ملف مريض جديد">
        <x-slot name="body">
            <form action="{{ route('patients.store') }}" method="POST">
                @include('patients._form', ['patient' => null])
            </form>
        </x-slot>
    </x-card>
@endsection
