#!/usr/bin/env bash
set -e

cd /var/www/html

# 1. Configurar puerto dinámico asignado por Render ($PORT) y APP_URL
PORT="${PORT:-80}"
printf "Listen %s\n" "$PORT" > /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
fi

# 2. Validar o normalizar APP_KEY para Laravel (soporta generateValue de Render)
if [ -z "${APP_KEY:-}" ]; then
    echo "[Equidata] ADVERTENCIA: APP_KEY no definida. Generando clave temporal..."
    export APP_KEY="$(php -r 'echo "base64:" . base64_encode(random_bytes(32));')"
else
    export APP_KEY="$(php -r '
        $key = getenv("APP_KEY");
        if (str_starts_with($key, "base64:") || strlen($key) === 32) {
            echo $key;
        } else {
            $decoded = base64_decode($key, true);
            if ($decoded !== false && strlen($decoded) === 32) {
                echo "base64:" . $key;
            } else {
                echo "base64:" . base64_encode(hash("sha256", $key, true));
            }
        }
    ')"
fi

# 3. Asegurar directorios escribibles
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache \
         public/images/uploads

if [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
    chown -R www-data:www-data database
fi

chown -R www-data:www-data storage bootstrap/cache public/images/uploads
chmod -R 775 storage bootstrap/cache public/images/uploads

# 4. Limpiar cachés previos y esperar conexión a la base de datos para migrar
php artisan config:clear

echo "[Equidata] Ejecutando migraciones de base de datos..."
MAX_RETRIES=12
RETRY=0
until php artisan migrate --force; do
    RETRY=$((RETRY + 1))
    if [ "$RETRY" -ge "$MAX_RETRIES" ]; then
        echo "[Equidata] ERROR: No se pudo conectar a la base de datos tras $MAX_RETRIES intentos."
        exit 1
    fi
    echo "[Equidata] Base de datos no disponible aún. Reintentando ($RETRY/$MAX_RETRIES) en 3s..."
    sleep 3
done

# 5. Ejecutar DatabaseSeeder solo si no existen usuarios registrados
USER_COUNT="$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    try {
        echo \App\Models\User::count();
    } catch (\Throwable $e) {
        echo "-1";
    }
')"

if [ "$USER_COUNT" = "0" ]; then
    echo "[Equidata] Base de datos vacía: cargando datos iniciales (DatabaseSeeder)..."
    php artisan db:seed --force
fi

# 6. Cachear rutas y vistas para producción
php artisan route:cache || true
php artisan view:cache || true

echo "[Equidata] Iniciando Apache en el puerto ${PORT}..."
exec apache2-foreground
