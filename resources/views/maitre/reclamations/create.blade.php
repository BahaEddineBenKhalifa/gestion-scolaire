@extends('layouts.app')
@section('title', 'Nouvelle réclamation')
@section('content')
    <x-page-heading title="Nouvelle réclamation" description="Votre demande sera transmise au service de scolarité." />
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('maitre.reclamations.store') }}" class="space-y-5">
            @csrf
            <div><x-input-label for="sujet" value="Sujet" /><x-text-input id="sujet" name="sujet" class="mt-1 block w-full" :value="old('sujet')" maxlength="180" required /><x-input-error :messages="$errors->get('sujet')" class="mt-2" /></div>
            <div><x-input-label for="message" value="Votre message" /><textarea id="message" name="message" rows="7" maxlength="10000" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('message') }}</textarea><x-input-error :messages="$errors->get('message')" class="mt-2" /></div>
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-4"><a href="{{ route('maitre.reclamations.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Annuler</a><x-primary-button>Envoyer la réclamation</x-primary-button></div>
        </form>
    </div>
@endsection
