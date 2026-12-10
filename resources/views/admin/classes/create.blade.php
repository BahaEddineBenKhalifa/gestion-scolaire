@extends('layouts.app')
@section('title', 'Créer une classe')
@section('content')
    <x-page-heading title="Créer une classe" description="Associez le groupe à une année scolaire." />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">@include('admin.classes._form')</div>
@endsection
