@extends('layouts.app')
@section('title', 'Modifier un compte')
@section('content')
    <x-page-heading title="Modifier un compte" description="Mettez à jour le profil et les droits d’accès." />
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@include('admin.utilisateurs._form')</div>
@endsection
