@extends('layouts.main-body-structer')
@section('page-title') حجز موعد @endsection
@section('content')<x-card title="موعد جديد"><x-slot name="body"><form action="{{ route('appointments.store') }}" method="POST">@include('appointments._form')</form></x-slot></x-card>@endsection
