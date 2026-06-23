@extends('layouts.main-body-structer')
@section('page-title') تعديل مسير راتب @endsection
@section('content')<x-card title="تعديل مسير راتب"><x-slot name="body"><form action="{{ route('payrolls.update', $payroll) }}" method="POST">@method('PUT')@include('payrolls._form')</form></x-slot></x-card>@endsection
