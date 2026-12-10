<?php

namespace App\Support;

use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;

/**
 * Recherche, filtres, tri et pagination des listes, lus dans la query string.
 *
 * Paramètres : `q` (recherche), un paramètre par filtre déclaré, `sort` et `dir` (tri),
 * `per_page` (lignes par page). Tout ce qui n'est pas déclaré par le contrôleur est ignoré :
 * le tri ne porte que sur les clés listées, la taille de page que sur PER_PAGE_OPTIONS.
 *
 *   DataGrid::paginate($query, $request, [
 *       'search' => ['nom', 'prenom', 'classe.nom'],             // colonne, ou relation.colonne
 *       'filters' => ['statut' => 'statut', 'actif' => fn ($q, $v) => …],
 *       'sorts' => ['nom' => 'nom', 'classe' => fn ($q, $dir) => …],
 *       'default' => ['nom', 'asc'],
 *       'per_page' => 20,
 *   ]);
 */
final class DataGrid
{
    public const PER_PAGE_OPTIONS = [10, 20, 30, 50, 100];

    /**
     * @param  array{search?: list<string>, filters?: array<string, string|Closure>, sorts?: array<string, string|Closure>, default?: array{0: string, 1?: string}, per_page?: int}  $config
     */
    public static function paginate(Builder|Relation $query, Request $request, array $config): LengthAwarePaginator
    {
        // Une relation (ex. les enfants d'un parent) est gardée telle quelle : elle transmet les
        // appels à sa requête tout en conservant ses propres colonnes et jointures à la pagination.
        self::applySearch($query, trim((string) $request->query('q', '')), $config['search'] ?? []);
        self::applyFilters($query, $request, $config['filters'] ?? []);
        self::applySort($query, $request, $config['sorts'] ?? [], $config['default'] ?? null);

        $perPage = (int) $request->query('per_page', $config['per_page'] ?? 20);
        if (! in_array($perPage, self::PER_PAGE_OPTIONS, true)) {
            $perPage = $config['per_page'] ?? 20;
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /** Recherche insensible à la casse, compatible PostgreSQL et SQLite. */
    private static function applySearch(Builder|Relation $query, string $term, array $columns): void
    {
        if ($term === '' || $columns === []) {
            return;
        }

        // « ! » comme caractère d'échappement : une barre oblique inverse dans la requête dérouterait
        // l'analyseur de paramètres de PDO pour PostgreSQL.
        $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($term)).'%';

        $query->where(function (Builder $where) use ($columns, $like) {
            foreach ($columns as $column) {
                if (str_contains($column, '.')) {
                    $relation = substr($column, 0, strrpos($column, '.'));
                    $field = substr($column, strrpos($column, '.') + 1);
                    $where->orWhereHas($relation, fn (Builder $related) => $related
                        ->whereRaw('LOWER('.$related->qualifyColumn($field).") LIKE ? ESCAPE '!'", [$like]));
                } else {
                    $where->orWhereRaw('LOWER('.$where->qualifyColumn($column).") LIKE ? ESCAPE '!'", [$like]);
                }
            }
        });
    }

    private static function applyFilters(Builder|Relation $query, Request $request, array $filters): void
    {
        foreach ($filters as $param => $filter) {
            $value = $request->query($param);
            if (! is_string($value) || $value === '') {
                continue;
            }

            if ($filter instanceof Closure) {
                $filter($query, $value);
            } else {
                $query->where($query->qualifyColumn($filter), $value);
            }
        }
    }

    private static function applySort(Builder|Relation $query, Request $request, array $sorts, ?array $default): void
    {
        $key = $request->query('sort');
        $dir = strtolower((string) $request->query('dir')) === 'desc' ? 'desc' : 'asc';

        if (! is_string($key) || ! array_key_exists($key, $sorts)) {
            if (! $default) {
                return;
            }
            [$key, $dir] = [$default[0], $default[1] ?? 'asc'];
        }

        $sort = $sorts[$key];
        $sort instanceof Closure ? $sort($query, $dir) : $query->orderBy($query->qualifyColumn($sort), $dir);

        // Départage stable : une même page ne change pas de contenu d'un chargement à l'autre.
        $query->orderBy($query->qualifyColumn($query->getModel()->getKeyName()), $dir);
    }

    /**
     * Tri sur une colonne d'un modèle lié par clé étrangère (ex. le nom de l'élève d'un paiement),
     * par sous-requête : pas de jointure, donc pas de colonnes en double dans le résultat.
     *
     * @param  class-string<Model>  $related
     */
    public static function byRelated(string $related, string $column, string $foreignKey): Closure
    {
        return function ($query, string $dir) use ($related, $column, $foreignKey) {
            $model = new $related;
            $query->orderBy(
                $model->newQuery()->select($model->qualifyColumn($column))
                    ->whereColumn($model->getQualifiedKeyName(), $query->qualifyColumn($foreignKey))
                    ->limit(1),
                $dir,
            );
        };
    }

    /** Ordre réel des jours (une colonne texte se trierait « jeudi, lundi, mardi… »). */
    public static function weekdayOrder(string $column): string
    {
        $cases = collect(['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'])
            ->map(fn ($jour, $i) => "WHEN '{$jour}' THEN ".($i + 1))
            ->implode(' ');

        return "CASE {$column} {$cases} END";
    }
}
