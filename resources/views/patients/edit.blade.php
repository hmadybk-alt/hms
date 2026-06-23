@extends('layouts.main-body-structer')

@section('page-title')
    تعديل مريض
@endsection

@section('content')
    <x-card title="تعديل بيانات المريض">
        <x-slot name="body">
            <form action="{{ route('patients.update', $patient) }}" method="POST">
                @method('PUT')
                @include('patients._form')
            </form>
        </x-slot>
    </x-card>
@endsection
