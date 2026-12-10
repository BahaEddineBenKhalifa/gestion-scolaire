@extends('layouts.app')
@section('title', 'Créer un compte')
@section('content')
    <x-page-heading title="Créer un compte" description="Attribuez un rôle et configurez l’accès à la plateforme." />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">@include('admin.utilisateurs._form')</div>
@endsection
