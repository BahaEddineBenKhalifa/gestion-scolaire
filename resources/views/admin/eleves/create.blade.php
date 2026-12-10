@extends('layouts.app')
@section('title', 'Ajouter un élève')
@section('content')
    <x-page-heading title="Ajouter un élève" description="Rattachez l’élève à une classe et à ses responsables." />
    <div class="max-w-4xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">@include('admin.eleves._form')</div>
@endsection
