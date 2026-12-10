# Structure du projet — Gestion administrative d’écoles privées

## Base existante et choix

Le dossier `projet1` contient déjà un squelette Laravel 12 (`laravel/framework ^12.0`) et utilise Vite avec Tailwind CSS 4. La contrainte Composer actuelle `php ^8.2` accepte PHP 8.3. Les dépendances sont déjà installées; le squelette utilise encore SQLite par défaut. Breeze n’est pas encore installé. Un contrôleur `OrderController` préexiste : il est laissé intact, sans le réaffecter au domaine scolaire.

On conserve cette base Laravel 12 plutôt que de générer un autre projet. L’arborescence ci-dessous est une cible logique pour les étapes suivantes : les dossiers et fichiers métier représentés ne sont pas créés dans ce livrable.

## Arborescence cible

```text
projet1/
├── app/
│   ├── Enums/                         # Rôles et états métier
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Scolarite/
│   │   │   ├── Maitre/
│   │   │   └── Parent/
│   │   ├── Middleware/                # Vérification du rôle
│   │   └── Requests/                  # Validation par cas d’usage/rôle
│   ├── Models/                        # Modèles Eloquent et relations
│   ├── Policies/                      # Autorisations par ressource
│   └── Services/
│       ├── Ocr/                       # Extraction et traitement OCR
│       └── ...                        # Règles métier réutilisables
├── bootstrap/
│   └── app.php                        # Enregistrement middleware / routing Laravel 12
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── layouts/
│       ├── components/
│       ├── auth/                      # Écrans générés par Breeze Blade
│       ├── admin/
│       ├── scolarite/
│       ├── maitre/
│       └── parent/
├── routes/
│   ├── web.php                        # Points d’entrée et groupes de routes web
│   ├── auth.php                       # Routes d’authentification Breeze
│   ├── admin.php                      # À répartir par rôle si utile
│   ├── scolarite.php
│   ├── maitre.php
│   └── parent.php
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example
├── composer.json
├── package.json
└── vite.config.js
```

Laravel fournit déjà les répertoires `app`, `bootstrap`, `database`, `resources`, `routes` et `tests`, ainsi que les fichiers Composer et Vite. Les sous-dossiers par rôle et les fichiers de routes séparés sont des propositions : ils ne seront ajoutés qu’avec les fonctionnalités correspondantes. Les routes d’authentification de Breeze seront chargées depuis les routes web selon le scaffold généré.

## Commandes d’installation (PowerShell)

À exécuter depuis `projet 1\projet1` dans un environnement local PHP 8.3, Composer, Node.js et npm :

```powershell
Set-Location 'C:\Users\lenovo\Desktop\2eme cycle\laravel\projet 1\projet1'
php -v
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Pour générer une clé uniquement si `APP_KEY` est vide, puis ajouter l’authentification Blade :

```powershell
if (-not (Select-String -Path .env -Pattern '^APP_KEY=.+$' -Quiet)) { php artisan key:generate }
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
```

Lancer ensuite le serveur Laravel (`php artisan serve`) et, dans un autre terminal, Vite (`npm run dev`). Après configuration de la connexion PostgreSQL dans l’étape dédiée, exécuter `php artisan migrate`. Ne pas migrer avant cette configuration : le `.env` local existant et la base SQLite ne sont pas modifiés dans ce livrable.

## Choix d’organisation

- Séparer les contrôleurs et vues par rôle garde les écrans et parcours lisibles; les Form Requests et Policies portent respectivement validation et autorisation.
- Garder les modèles Eloquent dans `app/Models` et isoler les traitements OCR/règles partagées dans `app/Services`.
- Conserver les migrations, seeders et factories Laravel dans `database`; les scénarios de comportement vont dans `tests/Feature` et les tests isolés dans `tests/Unit`.
- Le middleware Laravel 12 se déclare dans `bootstrap/app.php`. Cette structure ne crée ni middleware ni route à cette étape.
