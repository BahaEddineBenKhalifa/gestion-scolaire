@extends('layouts.app')
@section('title', 'Modifier une affectation')
@section('content')
    <x-page-heading title="Modifier l’affectation" />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">@include('admin.enseignements._form')</div>
@endsection
