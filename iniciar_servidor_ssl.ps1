# INICIAR SISTEMA CLÍNICO VETERINARIA CELI CON SSL (HTTPS)
$php = "C:\xampp\php\php.exe"
$artisan = "C:\veterinaria_caballos\artisan"

Write-Host "==========================================================" -ForegroundColor DarkYellow
Write-Host "   VETERINARIA CELI • SUITE CLÍNICA EQUINA v3.0          " -ForegroundColor Yellow
Write-Host "   Iniciando Servidor Web Seguro en HTTPS (Puerto 8443)   " -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor DarkYellow
Write-Host "Certificado SSL: C:\veterinaria_caballos\ssl\localhost.crt" -ForegroundColor Gray
Write-Host "URL de Acceso:   https://127.0.0.1:8443/login" -ForegroundColor Green
Write-Host "----------------------------------------------------------" -ForegroundColor DarkGray
Write-Host "Presione Ctrl + C para detener el servidor." -ForegroundColor White

& $php $artisan serve --port=8443
