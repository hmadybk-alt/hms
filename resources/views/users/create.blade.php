@extends('layouts.main-body-structer')

@section('page-title')
    المستخدمون
@endsection

@section('content')
    <x-card title="إضافة مستخدم">
        <x-slot name="body">
            <form action="{{ route('users.store') }}" method="POST">
                @include('users._form', ['user' => null])
            </form>
        </x-slot>
    </x-card>
@endsection
