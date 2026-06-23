@extends('layouts.main-body-structer')
@section('page-title') مسير راتب جديد @endsection
@section('content')<x-card title="إنشاء مسير راتب"><x-slot name="body"><form action="{{ route('payrolls.store') }}" method="POST">@include('payrolls._form')</form></x-slot></x-card>@endsection
