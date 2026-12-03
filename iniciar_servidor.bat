@echo off
title Veterinaria Celi - Servidor Seguro
echo Iniciando servidor de Laravel...
start "" "http://127.0.0.1:8000"
C:\xampp\php\php.exe C:\veterinaria_caballos\artisan serve --port=8000
pause
