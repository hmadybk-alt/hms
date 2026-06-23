@extends('layouts.main-body-structer')

@section('page-title')
    المستخدمون
@endsection

@section('content')
    <x-card title="تعديل بيانات المستخدم">
        <x-slot name="body">
            <form action="{{ route('users.update', $user) }}" method="POST">
                @method('PUT')
                @include('users._form')
            </form>
        </x-slot>
    </x-card>
@endsection
