@extends('layouts.main-body-structer')
@section('page-title') تعديل فاتورة @endsection
@section('content')<x-card title="تعديل الفاتورة"><x-slot name="body"><form action="{{ route('invoices.update', $invoice) }}" method="POST">@method('PUT') @include('invoices._form')</form></x-slot></x-card>@endsection
