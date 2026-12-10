@extends('layouts.app')
@section('title', 'Modifier une note')
@section('content')
    <x-page-heading title="Modifier la note" description="Les notes déjà validées ne peuvent plus être modifiées." />
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@include('maitre.notes._form')</div>
@endsection
