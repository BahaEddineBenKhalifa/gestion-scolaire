@extends('layouts.app')
@section('title', 'Créer une matière')
@section('content')
    <x-page-heading title="Créer une matière" />
    <div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@include('admin.matieres._form')</div>
@endsection
