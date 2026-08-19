@echo off

echo ========================================
echo Building frontend
echo ========================================
call npm run build

echo.
echo ========================================
echo Starting Docker containers
echo ========================================
docker-compose -p bbu up -d

echo.
echo ========================================
echo Running Laravel migrations
echo ========================================
docker-compose -p bbu exec app php artisan config:clear
docker-compose -p bbu exec app php artisan migrate

echo.
echo ========================================
echo Done
echo ========================================

timeout /t 50
pause