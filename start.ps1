# Script PowerShell pour démarrer WikiCoaster
# Exécuter avec: .\start.ps1

Write-Host "========================================"  -ForegroundColor Cyan
Write-Host " WikiCoaster - Script de demarrage" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Fonction pour afficher les erreurs
function Show-Error {
    param($message)
    Write-Host "ERREUR: $message" -ForegroundColor Red
}

# Fonction pour afficher les succès
function Show-Success {
    param($message)
    Write-Host "OK: $message" -ForegroundColor Green
}

# 1. Composer install
Write-Host "[1/8] Installation des dependances PHP..." -ForegroundColor Yellow
try {
    composer install --no-interaction
    if ($LASTEXITCODE -eq 0) {
        Show-Success "Dependances PHP installees"
    } else {
        Show-Error "Installation Composer echouee"
        exit 1
    }
} catch {
    Show-Error "Impossible d'executer Composer"
    exit 1
}

Write-Host ""

# 2. NPM install
Write-Host "[2/8] Installation des dependances NPM..." -ForegroundColor Yellow
try {
    # Utiliser cmd pour éviter le problème de politique d'exécution
    cmd /c "npm install"
    if ($LASTEXITCODE -eq 0) {
        Show-Success "Dependances NPM installees"
    } else {
        Show-Error "Installation NPM echouee"
        exit 1
    }
} catch {
    Show-Error "Impossible d'executer npm"
    Write-Host "Verifiez que Node.js est installe" -ForegroundColor Yellow
    exit 1
}

Write-Host ""

# 3. Docker
Write-Host "[3/8] Demarrage de Docker..." -ForegroundColor Yellow
try {
    docker-compose up -d database
    if ($LASTEXITCODE -eq 0) {
        Show-Success "Docker demarre"
    } else {
        Show-Error "Impossible de demarrer Docker"
        Write-Host "Verifiez que Docker Desktop est lance" -ForegroundColor Yellow
        exit 1
    }
} catch {
    Show-Error "Docker n'est pas accessible"
    exit 1
}

Write-Host ""

# 4. Attente
Write-Host "[4/8] Attente du demarrage de la base de donnees..." -ForegroundColor Yellow
Start-Sleep -Seconds 5
Show-Success "Base de donnees prete"

Write-Host ""

# 5. Création de la DB
Write-Host "[5/8] Creation de la base de donnees..." -ForegroundColor Yellow
try {
    symfony console doctrine:database:create --if-not-exists
    if ($LASTEXITCODE -eq 0) {
        Show-Success "Base de donnees creee"
    } else {
        Write-Host "La base existe peut-etre deja" -ForegroundColor Yellow
    }
} catch {
    Write-Host "Erreur lors de la creation de la DB" -ForegroundColor Yellow
}

Write-Host ""

# 6. Migrations
Write-Host "[6/8] Execution des migrations..." -ForegroundColor Yellow
try {
    symfony console doctrine:migrations:migrate --no-interaction
    if ($LASTEXITCODE -eq 0) {
        Show-Success "Migrations executees"
    } else {
        Write-Host "Tentative avec doctrine:schema:update..." -ForegroundColor Yellow
        symfony console doctrine:schema:update --force
        if ($LASTEXITCODE -eq 0) {
            Show-Success "Schema mis a jour"
        }
    }
} catch {
    Write-Host "Erreur lors des migrations" -ForegroundColor Yellow
}

Write-Host ""

# 7. Fixtures (optionnel)
Write-Host "[6.5/8] Chargement des donnees de test (fixtures)..." -ForegroundColor Yellow
$loadFixtures = Read-Host "Voulez-vous charger les donnees de test? (o/N)"
if ($loadFixtures -eq "o" -or $loadFixtures -eq "O" -or $loadFixtures -eq "y" -or $loadFixtures -eq "Y") {
    try {
        symfony console doctrine:fixtures:load --no-interaction
        if ($LASTEXITCODE -eq 0) {
            Show-Success "Fixtures chargees"
            Write-Host "  - Admin: username=admin, password=admin" -ForegroundColor Cyan
            Write-Host "  - User: username=user, password=user" -ForegroundColor Cyan
        }
    } catch {
        Write-Host "Erreur lors du chargement des fixtures" -ForegroundColor Yellow
    }
}

Write-Host ""

# 8. Dossier uploads
Write-Host "[7/8] Verification du dossier uploads..." -ForegroundColor Yellow
if (-not (Test-Path "public\uploads")) {
    New-Item -ItemType Directory -Path "public\uploads" -Force | Out-Null
    Show-Success "Dossier uploads cree"
} else {
    Show-Success "Dossier uploads existe deja"
}

Write-Host ""

# 9. Webpack
Write-Host "[8/8] Compilation des assets..." -ForegroundColor Yellow
Write-Host "Lancement de npm run watch dans une nouvelle fenetre..." -ForegroundColor Cyan
Start-Process cmd -ArgumentList "/k", "cd /d `"$PWD`" && npm run watch"
Show-Success "Webpack Encore demarre dans une nouvelle fenetre"

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host " Installation terminee !" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Pour demarrer le serveur Symfony:" -ForegroundColor Cyan
Write-Host "  symfony serve" -ForegroundColor White
Write-Host ""
Write-Host "Puis ouvrez dans votre navigateur:" -ForegroundColor Cyan
Write-Host "  http://127.0.0.1:8000" -ForegroundColor White
Write-Host ""
Write-Host "Appuyez sur une touche pour fermer..." -ForegroundColor Gray
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
