@extends('layouts.app')
@section('title', 'Modifier une classe')
@section('content')
    <x-page-heading title="Modifier la classe" />
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@include('admin.classes._form')</div>
@endsection
