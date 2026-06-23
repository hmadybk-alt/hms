@extends('layouts.main-body-structer')
@section('page-title') تعديل موعد @endsection
@section('content')<x-card title="تعديل الموعد"><x-slot name="body"><form action="{{ route('appointments.update', $appointment) }}" method="POST">@method('PUT') @include('appointments._form')</form></x-slot></x-card>@endsection
