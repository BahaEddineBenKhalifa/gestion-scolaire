@extends('layouts.app')
@section('title', 'Ajouter une séance')
@section('content')
    <x-page-heading title="Ajouter une séance" />
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@include('scolarite.emplois-du-temps._form')</div>
@endsection
