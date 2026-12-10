@extends('layouts.app')
@section('title', 'Modifier une année scolaire')
@section('content')
    <x-page-heading title="Modifier l’année scolaire" />
    <div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@include('admin.annees-scolaires._form')</div>
@endsection
