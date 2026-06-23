@extends('layouts.main-body-structer')
@section('page-title') تعديل زيارة @endsection
@section('content')<x-card title="تعديل الزيارة"><x-slot name="body"><form action="{{ route('visits.update', $visit) }}" method="POST">@method('PUT') @include('visits._form')</form></x-slot></x-card>@endsection
