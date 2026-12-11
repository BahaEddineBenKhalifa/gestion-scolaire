@extends('layouts.app')
@section('title', 'Ajouter un plan d’études')
@section('content')
    <x-page-heading title="Ajouter un plan d’études" description="Montant de l’année découpé en tranches ; laissez vides les lignes inutiles." />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">@include('admin.plans-etudes._form')</div>
@endsection
