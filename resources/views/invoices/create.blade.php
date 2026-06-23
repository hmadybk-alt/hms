@extends('layouts.main-body-structer')
@section('page-title') فاتورة جديدة @endsection
@section('content')<x-card title="إنشاء فاتورة"><x-slot name="body"><form action="{{ route('invoices.store') }}" method="POST">@include('invoices._form')</form></x-slot></x-card>@endsection
