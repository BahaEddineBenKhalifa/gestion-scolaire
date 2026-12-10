@extends('layouts.app')
@section('title', 'Modifier un élève')
@section('content')
    <x-page-heading title="Modifier le dossier élève" />
    <div class="max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@include('admin.eleves._form')</div>
@endsection
