@echo off
echo ========================================
echo  WikiCoaster - Script de demarrage
echo ========================================
echo.

echo [1/8] Installation des dependances PHP...
call composer install
if %errorlevel% neq 0 (
    echo ERREUR: Installation Composer echouee
    pause
    exit /b 1
)

echo.
echo [2/8] Installation des dependances NPM...
call npm install
if %errorlevel% neq 0 (
    echo ERREUR: Installation NPM echouee
    pause
    exit /b 1
)

echo.
echo [3/8] Demarrage de Docker...
docker-compose up -d database
if %errorlevel% neq 0 (
    echo ERREUR: Impossible de demarrer Docker
    echo Verifiez que Docker Desktop est lance
    pause
    exit /b 1
)

echo.
echo [4/8] Attente du demarrage de la base de donnees...
timeout /t 5 /nobreak >nul

echo.
echo [5/8] Creation de la base de donnees...
call symfony console doctrine:database:create --if-not-exists
if %errorlevel% neq 0 (
    echo ATTENTION: La base existe peut-etre deja
)

echo.
echo [6/8] Execution des migrations...
call symfony console doctrine:migrations:migrate --no-interaction
if %errorlevel% neq 0 (
    echo ATTENTION: Tentative avec doctrine:schema:update
    call symfony console doctrine:schema:update --force
)

echo.
echo [7/8] Creation du dossier uploads...
if not exist "public\uploads" mkdir public\uploads

echo.
echo [8/8] Compilation des assets...
start cmd /k "npm run watch"

echo.
echo ========================================
echo  Installation terminee !
echo ========================================
echo.
echo Pour demarrer le serveur:
echo   symfony serve
echo.
echo Puis ouvrez: http://127.0.0.1:8000
echo.
pause
