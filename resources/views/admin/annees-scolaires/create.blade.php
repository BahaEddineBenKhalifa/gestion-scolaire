@extends('layouts.app')
@section('title', 'Créer une année scolaire')
@section('content')
    <x-page-heading title="Créer une année scolaire" />
    <div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@include('admin.annees-scolaires._form')</div>
@endsection
