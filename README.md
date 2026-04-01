# SIGED Tour

Projet Laravel 11 pour la collecte et l'exploitation des donnees Obstour.

## Ce qui a ete prepare

- des migrations Laravel qui reconstruisent le schema metier complet de l'application
- un seeding initial pour les roles `admin`, `obstour`, `compagnie`
- un compte administrateur cree automatiquement au premier `migrate --seed`
- un environnement Docker avec Laravel + PostgreSQL
- un demarrage Docker qui attend la base puis lance automatiquement `php artisan migrate --seed`
- des scripts PowerShell pour lancement local, lancement Docker et reset complet Docker
- le dump SQL historique est conserve en archive et n'est plus la source principale du schema
    
## Demarrage local sans Docker

Prerequis:

- PHP 8.2+
- Composer
- Node.js / npm
- PostgreSQL 14+

Etapes:

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Raccourci disponible:

```bash
composer setup
```

Sous PowerShell:

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\setup-local.ps1
```

## Demarrage avec Docker

Prerequis:

- Docker
- Docker Compose

Lancer le projet:

```bash
docker compose up --build
```

Sous PowerShell:

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\start-docker.ps1
```

Application:

- URL: `http://localhost:8000`
- PostgreSQL: `localhost:5432`

Le conteneur applicatif:

- attend que PostgreSQL soit disponible
- genere la cle Laravel si besoin
- lance automatiquement `php artisan migrate --seed`
- cree le lien `storage`

## Identifiants admin par defaut

- Email: `admin@gmail.com`
- Mot de passe: `password`

Variables modifiables dans `.env` ou via Docker:

- `ADMIN_NAME`
- `ADMIN_EMAIL`
- `ADMIN_PASSWORD`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`
- `APP_PORT`

## Scripts utilitaires

- `scripts/setup-local.ps1` : installe les dependances, genere la cle, lance les migrations et build les assets
- `scripts/start-docker.ps1` : lance `docker compose up --build`
- `scripts/reset-docker.ps1` : lance `docker compose down -v` puis `docker compose up --build`

## Structure base de donnees

Les tables metier creees automatiquement par les migrations sont:

- `compagnies`
- `users`
- `formulaires`
- `mensuels`
- `formulairebars`
- `notifications`
- `activite`
- `barometres`
- `billetsaeriennes`
- `nbbilletdests`
- `cacircuits`
- `cabilletteries`
- `emplois`
- `vactivites`
- `zones`
- ainsi que les tables Laravel/Spatie requises (`sessions`, `cache`, `jobs`, `roles`, `permissions`, etc.)

Le dump SQL historique est archive ici et ne doit plus etre importe manuellement:

- `database/legacy/DB Obstour finale with notif.sql`

## Reinitialiser completement la base

Local:

```bash
php artisan migrate:fresh --seed
```

Docker:

```bash
docker compose exec app php artisan migrate:fresh --seed
```

Reset Docker complet:

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\reset-docker.ps1
```
