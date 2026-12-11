@extends('layouts.app')
@section('title', 'Modifier le plan d’études')
@section('content')
    <x-page-heading title="Modifier le plan d’études" description="Les paiements déjà validés sont réaffectés aux nouvelles tranches." />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">@include('admin.plans-etudes._form')</div>
@endsection
