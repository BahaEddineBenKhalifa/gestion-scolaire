@extends('layouts.app')
@section('title', 'Modifier une matière')
@section('content')
    <x-page-heading title="Modifier la matière" />
    <div class="max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">@include('admin.matieres._form')</div>
@endsection
