@extends('layouts.main-body-structer')

@section('page-title')
    إضافة دور
@endsection

@section('content')
    <x-card title="دور جديد">
        <x-slot name="body">
            <form action="{{ route('roles.store') }}" method="POST">
                @include('roles._form')
            </form>
        </x-slot>
    </x-card>
@endsection
