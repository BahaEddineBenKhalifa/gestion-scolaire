@props(['value'])

@php
    $labels = [
        'en_attente' => 'En attente',
        'a_verifier' => 'À vérifier',
        'echec' => 'Échec',
        'termine' => 'Terminé',
        'validee' => 'Validée',
        'valide' => 'Validé',
        'rejete' => 'Rejeté',
        'ouverte' => 'Ouverte',
        'en_cours' => 'En cours',
        'resolue' => 'Résolue',
        'rejetee' => 'Rejetée',
        'present' => 'Présent',
        'absent' => 'Absent',
        'retard' => 'En retard',
        'active' => 'Actif',
        'inactive' => 'Inactif',
        'reglee' => 'Réglée',
        'partielle' => 'Partielle',
        'en_retard' => 'En retard',
        'a_venir' => 'À venir',
        'a_jour' => 'À jour',
        'sans_plan' => 'Sans plan d’études',
    ];
    $tone = match ($value) {
        'validee', 'valide', 'resolue', 'present', 'active', 'termine', 'reglee', 'a_jour' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'en_attente', 'en_cours', 'a_verifier', 'retard', 'partielle' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'rejete', 'rejetee', 'absent', 'inactive', 'echec', 'en_retard' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        default => 'bg-slate-100 text-slate-700 ring-slate-500/10',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset '.$tone]) }}>
    {{ $labels[$value] ?? ucfirst(str_replace('_', ' ', $value)) }}
</span>
