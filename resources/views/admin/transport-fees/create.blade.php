@extends('layouts.admin')

@section('title', 'Tambah Biaya Transport')
@section('page-title', 'Tambah Biaya Transport')
@section('page-subtitle', 'Tambahkan area atau jarak baru beserta biayanya')

@section('content')
<form method="POST" action="{{ route('admin.transport-fees.store') }}" class="tf-form-card">
    @csrf
    @include('admin.transport-fees._form')
</form>
@endsection