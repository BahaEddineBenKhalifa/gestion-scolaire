<?php

namespace App\Support;

use App\Models\User;

/**
 * Le menu de chaque espace, défini une seule fois : la barre latérale et la palette de recherche
 * (Ctrl + K) le lisent toutes les deux.
 */
class Navigation
{
    /**
     * @return list<array{label: string, items: list<array{label: string, route: string, active: string, icon: string}>}>
     */
    public static function for(?User $user): array
    {
        return match ($user?->role) {
            User::ROLE_ADMIN => [
                ['label' => 'Général', 'items' => [
                    self::item('Vue d’ensemble', 'admin.dashboard', 'admin.dashboard', 'dashboard'),
                ]],
                ['label' => 'Gestion', 'items' => [
                    self::item('Utilisateurs', 'admin.utilisateurs.index', 'admin.utilisateurs.*', 'users'),
                    self::item('Élèves', 'admin.eleves.index', 'admin.eleves.*', 'student'),
                    self::item('Classes', 'admin.classes.index', 'admin.classes.*', 'school'),
                    self::item('Matières', 'admin.matieres.index', 'admin.matieres.*', 'book'),
                    self::item('Années scolaires', 'admin.annees-scolaires.index', 'admin.annees-scolaires.*', 'calendar'),
                    self::item('Affectations', 'admin.enseignements.index', 'admin.enseignements.*', 'link'),
                    self::item('Plans d’études', 'admin.plans-etudes.index', 'admin.plans-etudes.*', 'wallet'),
                ]],
            ],
            User::ROLE_SCOLARITE => [
                ['label' => 'Général', 'items' => [
                    self::item('Vue d’ensemble', 'scolarite.dashboard', 'scolarite.dashboard', 'dashboard'),
                ]],
                ['label' => 'Suivi scolaire', 'items' => [
                    self::item('Vérification des notes', 'scolarite.notes.index', 'scolarite.notes.*', 'clipboard-check'),
                    self::item('Frais de scolarité', 'scolarite.frais.index', 'scolarite.frais.*', 'wallet'),
                    self::item('Paiements', 'scolarite.paiements.index', 'scolarite.paiements.*', 'inbox'),
                    self::item('Réclamations', 'scolarite.reclamations.index', 'scolarite.reclamations.*', 'message'),
                    self::item('Emplois du temps', 'scolarite.emplois-du-temps.index', 'scolarite.emplois-du-temps.*', 'calendar'),
                ]],
            ],
            User::ROLE_MAITRE => [
                ['label' => 'Général', 'items' => [
                    self::item('Vue d’ensemble', 'maitre.dashboard', 'maitre.dashboard', 'dashboard'),
                ]],
                ['label' => 'Ma classe', 'items' => [
                    self::item('Mon planning', 'maitre.emplois-du-temps.index', 'maitre.emplois-du-temps.*', 'calendar'),
                    self::item('Présences', 'maitre.presences.index', 'maitre.presences.*', 'calendar-check'),
                    self::item('Notes', 'maitre.notes.index', 'maitre.notes.*', 'clipboard-check'),
                    self::item('Réclamations', 'maitre.reclamations.index', 'maitre.reclamations.*', 'message'),
                ]],
            ],
            User::ROLE_PARENT => [
                ['label' => 'Général', 'items' => [
                    self::item('Vue d’ensemble', 'parent.dashboard', 'parent.dashboard', 'dashboard'),
                ]],
                ['label' => 'Ma famille', 'items' => [
                    self::item('Mes enfants', 'parent.enfants.index', 'parent.enfants.index', 'student'),
                    self::item('Planning', 'parent.planning.index', ['parent.planning.*', 'parent.enfants.emploi-du-temps'], 'calendar'),
                    self::item('Présences', 'parent.presences.index', ['parent.presences.*', 'parent.enfants.presences'], 'calendar-check'),
                    self::item('Notes', 'parent.notes.index', ['parent.notes.*', 'parent.enfants.notes'], 'clipboard-check'),
                    self::item('Frais de scolarité', 'parent.frais.index', ['parent.frais.*', 'parent.paiements.*', 'parent.enfants.echeancier'], 'wallet'),
                    self::item('Réclamations', 'parent.reclamations.index', 'parent.reclamations.*', 'message'),
                ]],
            ],
            default => [],
        };
    }

    /**
     * Les recherches d'enregistrements proposées par la palette (administration seulement).
     *
     * @return list<array{label: string, url: string, icon: string}>
     */
    public static function searchesFor(?User $user): array
    {
        if ($user?->role !== User::ROLE_ADMIN) {
            return [];
        }

        return [
            ['label' => 'Élèves', 'url' => route('admin.eleves.index'), 'icon' => 'student'],
            ['label' => 'Utilisateurs', 'url' => route('admin.utilisateurs.index'), 'icon' => 'users'],
        ];
    }

    public static function roleLabel(?string $role): string
    {
        return match ($role) {
            User::ROLE_ADMIN => 'Administrateur',
            User::ROLE_SCOLARITE => 'Scolarité',
            User::ROLE_MAITRE => 'Maître',
            User::ROLE_PARENT => 'Parent',
            default => ucfirst(str_replace('_', ' ', (string) $role)),
        };
    }

    /** @return array{label: string, route: string, active: string|list<string>, icon: string} */
    private static function item(string $label, string $route, string|array $active, string $icon): array
    {
        return compact('label', 'route', 'active', 'icon');
    }
}
