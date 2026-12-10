@extends('layouts.app')
@section('title', 'Saisir une note')
@section('content')
    <x-page-heading title="Saisir une note" description="La note sera transmise à la scolarité pour validation." />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">@include('maitre.notes._form')</div>
@endsection
