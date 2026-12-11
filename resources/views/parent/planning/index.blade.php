@extends('layouts.app')
@section('title', 'Planning')
@section('content')
    <x-page-heading title="Planning" :description="$enfant ? 'La semaine de '.$enfant->prenom.' en '.($enfant->classe?->nom ?? 'classe non attribuée').' : chaque séance avec sa matière et son enseignant.' : 'La semaine de cours de vos enfants.'" />
    @if($enfants->count() > 1)
        <div class="mb-4 flex flex-wrap gap-2">
            @foreach($enfants as $e)
                <a href="{{ route('parent.planning.index', ['enfant' => $e->id]) }}" @class(['rounded-xl px-4 py-2 text-sm font-semibold transition', 'bg-indigo-600 text-white shadow-sm' => $e->is($enfant), 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' => ! $e->is($enfant)])>{{ $e->prenom }} {{ $e->nom }}</a>
            @endforeach
        </div>
    @endif
    @if($enfant)
        <x-agenda :agenda="$agenda" vide="L’emploi du temps de cette classe n’est pas encore publié par la scolarité." />
    @else
        <div class="rounded-2xl border border-slate-200 bg-white"><x-empty-state message="Aucun enfant n’est associé à votre compte." /></div>
    @endif
@endsection
