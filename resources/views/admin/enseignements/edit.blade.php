@extends('layouts.app')
@section('title', 'Modifier une affectation')
@section('content')
    <x-page-heading title="Modifier l’affectation" />
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@include('admin.enseignements._form')</div>
@endsection
