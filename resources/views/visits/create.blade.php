@extends('layouts.main-body-structer')
@section('page-title') تسجيل زيارة @endsection
@section('content')<x-card title="زيارة طبية جديدة"><x-slot name="body"><form action="{{ route('visits.store') }}" method="POST">@include('visits._form')</form></x-slot></x-card>@endsection
