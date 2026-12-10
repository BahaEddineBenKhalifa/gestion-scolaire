@extends('layouts.app')
@section('title', 'Modifier une séance')
@section('content')
    <x-page-heading title="Modifier la séance" />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">@include('scolarite.emplois-du-temps._form')</div>
@endsection
