@extends('layouts.app')
@section('title', 'Mon planning')
@section('content')
    <x-page-heading title="Mon planning" description="Votre semaine de cours. Cliquez une séance pour faire l’appel de la classe." />
    <x-agenda :agenda="$agenda" :lien="fn ($seance) => route('maitre.presences.create', $seance)" lien-label="Faire l’appel"
              vide="Aucune séance planifiée : la scolarité construit l’emploi du temps." />
@endsection
