@echo off
cls
echo ══════════════════════════════════════════
echo   Snipe-IT License Edition
echo   Starting application...
echo ══════════════════════════════════════════
echo.

REM Check Docker is running
docker info > nul 2>&1
if errorlevel 1 (
    echo ❌ Docker is not running!
    echo Please start Docker Desktop first!
    pause
    exit
)

REM Start containers
echo Starting containers...
docker-compose up -d

REM Wait for DB to be ready
echo Waiting for database...
timeout /t 10 /nobreak > nul

REM Run migrations
echo Running migrations...
docker exec snipeit_app php artisan migrate --force
docker exec snipeit_app php artisan config:clear
docker exec snipeit_app php artisan view:clear

echo.
echo ══════════════════════════════════════════
echo   ✅ Snipe-IT is READY!
echo.
echo   Open browser:
echo   → App      : http://localhost
echo   → Database : http://localhost:8080
echo ══════════════════════════════════════════
echo.
pause
t