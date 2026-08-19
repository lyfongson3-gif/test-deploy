@echo off

docker-compose -f docker-compose.yml -p bbu up -d

docker-compose -f docker-compose.yml -p bbu exec app php artisan migrate

timeout 50
pause