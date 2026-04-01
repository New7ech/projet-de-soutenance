Write-Host "Initialisation locale du projet..."

if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
}

composer install
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

npm install
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

php artisan key:generate --force
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

php artisan migrate --seed
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

npm run build
exit $LASTEXITCODE
