@extends('layouts.main-body-structer')

@section('page-title')
    تعديل دور
@endsection

@section('content')
    <x-card title="تعديل الدور">
        <x-slot name="body">
            <form action="{{ route('roles.update', $role) }}" method="POST">
                @method('PUT')
                @include('roles._form')
            </form>
        </x-slot>
    </x-card>
@endsection
