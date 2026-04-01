Write-Host "Reinitialisation complete Docker..."
docker compose down -v
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

docker compose up --build
exit $LASTEXITCODE
