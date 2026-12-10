# Gestion administrative d’écoles privées

Application Laravel en français pour la gestion de la scolarité, des élèves, des notes, des paiements, des présences et des réclamations.

## Stack technique

- Laravel 12, PHP 8.3 dans Docker
- Blade, Laravel Breeze (authentification Blade), Tailwind CSS 4 et Vite
- PostgreSQL 16
- Docker Compose : PHP-FPM, Nginx et PostgreSQL
- Service OCR HTTP configurable pour l’import des relevés

## Prérequis

- Docker Desktop avec Docker Compose
- Composer et PHP 8.2+ si les dépendances PHP sont installées depuis l’hôte
- Node.js et npm pour compiler les ressources front-end

Le conteneur applicatif utilise PHP 8.3. La contrainte Composer du scaffold autorise PHP 8.2 ou ultérieur.

## Installation et démarrage

Depuis PowerShell, se placer à la racine du projet :

```powershell
Set-Location 'C:\Users\lenovo\Desktop\2eme cycle\laravel\projet 1\projet1'
```

Créer `.env` uniquement s’il n’existe pas déjà, puis installer les dépendances :

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
composer install
npm install
npm run build
```

Ne remplacez pas un `.env` existant. Vérifiez ses paramètres PostgreSQL et remplacez le mot de passe local d’exemple avant tout usage hors de votre poste. Vérifiez la configuration Compose puis démarrez les conteneurs :

```powershell
docker compose config
docker compose up -d
docker compose ps
```

Si `APP_KEY` est vide, générez-la une seule fois après le démarrage, puis redémarrez l’application. Ne régénérez pas une clé déjà utilisée :

```powershell
docker compose exec app php artisan key:generate
docker compose restart app
```

Créez le schéma PostgreSQL et les données de démonstration :

```powershell
docker compose exec app php artisan migrate --seed
```

Ouvrez ensuite [http://localhost:8080/login](http://localhost:8080/login). Le port HTTP par défaut est `8080`, publié uniquement sur l’interface locale. Il peut être changé avec `APP_HTTP_PORT` dans `.env`.

Pour arrêter les services sans supprimer les données PostgreSQL :

```powershell
docker compose down
```

Le volume `postgres_data` est conservé par cette commande. N’utilisez pas `docker compose down -v` sauf si vous souhaitez explicitement supprimer les données de la base.

## Comptes de démonstration

En environnement local, `php artisan db:seed` crée des comptes pour les rôles et des données scolaires de démonstration. Au premier seed, les comptes utilisent le mot de passe `password` :

| Rôle | Adresse |
|---|---|
| Administrateur | `admin@ecole.test` |
| Scolarité | `scolarite@ecole.test` |
| Maître | `maitre@ecole.test` |
| Parent | `parent@ecole.test` |
| Parent supplémentaire | `parent2@ecole.test` |

Le compte parent supplémentaire permet de vérifier l’isolation des données entre familles. Le seeder crée également des années scolaires, classes, matières, élèves, affectations, emplois du temps, présences, notes, échéanciers, paiements et réclamations.

Ces comptes et ce mot de passe sont réservés au développement local. `SchoolDemoSeeder` refuse les environnements autres que `local` et `testing`. Une réexécution conserve le mot de passe des comptes déjà existants; modifiez-le ensuite depuis l’administration si nécessaire.

## Fonctionnalités et accès

Après connexion, `/dashboard` redirige vers l’espace du rôle :

- `/admin` : utilisateurs, classes, matières, années scolaires, élèves et enseignements
- `/scolarite` : paiements, vérification des notes, réclamations et emplois du temps
- `/maitre` : planning, présences, notes et réclamations
- `/parent` : enfants, notes validées, planning, présences, paiements et réclamations

Les contrôles d’accès limitent les parents aux données de leurs enfants et les maîtres à leurs enseignements. Les parents ne voient que les notes validées.

## Configuration et import OCR

Les paramètres sont définis dans `.env` et lus par `config/services.php` :

```dotenv
OCR_SERVICE_URL=http://host.docker.internal:8090/v1/extractions
OCR_API_KEY=
OCR_SERVICE_TIMEOUT=120
```

L’URL par défaut permet au conteneur Laravel de joindre un service OCR publié sur l’hôte Windows, port `8090`. Modifiez-la si le service écoute ailleurs. `OCR_API_KEY` est facultative; l’en-tête `X-Api-Key` n’est envoyé que si une clé est renseignée. Le délai est exprimé en secondes.

La scolarité importe un fichier PDF, JPG ou PNG depuis `/scolarite/notes`. Les identifiants OCR sont rapprochés strictement avec les matricules de la classe et le code matière de l’enseignement choisi. Les éléments inconnus, les marqueurs spéciaux et les erreurs restent consultables dans le lot. Toute note extraite demeure en attente jusqu’à sa correction éventuelle et sa validation explicite.

## Tests et qualité

Depuis le projet :

```powershell
php artisan test
vendor\bin\pint --test
npm run build
```

Les tests OCR utilisent `Http::fake` et ne contactent pas le service réel. Les tests Laravel emploient SQLite en mémoire; ils ne migrent ni ne seedent la base PostgreSQL configurée dans `.env`.

## Configuration des ports

- `APP_HTTP_PORT` : port HTTP local de Nginx (défaut `8080`)
- `DB_FORWARD_PORT` : port PostgreSQL publié sur l’hôte (défaut `5432`)
- Dans le réseau Compose, Laravel se connecte au service `postgres` sur le port `5432`.

Les mots de passe et ports d’exemple conviennent uniquement à un environnement de développement local. Configurez des secrets distincts et une infrastructure adaptée avant tout déploiement.
