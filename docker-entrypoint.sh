#!/bin/bash
set -e

###############################################################################
# Academy LMS - Docker Entrypoint
# Waits for MySQL, runs migrations, caches config, starts Apache
###############################################################################

echo "============================================"
echo "  Academy LMS - Starting application..."
echo "============================================"

cd /var/www/html

# ---------------------------------------------------------------------------
# 0. Ensure .env file exists (Docker passes env via environment, but artisan needs the file)
# ---------------------------------------------------------------------------
if [ ! -f .env ]; then
    echo "[entrypoint] Creating .env from environment variables..."
    echo "APP_KEY=" > .env
fi

# ---------------------------------------------------------------------------
# 1. Wait for MySQL to be ready (if DB_HOST is set)
# ---------------------------------------------------------------------------
if [ -n "$DB_HOST" ] && [ "$DB_HOST" != "localhost" ] && [ "$DB_HOST" != "127.0.0.1" ]; then
    echo "[entrypoint] Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."

    MAX_RETRIES=30
    RETRY_COUNT=0

    while [ $RETRY_COUNT -lt $MAX_RETRIES ]; do
        if php -r "try { new PDO('mysql:host='.\$_SERVER['DB_HOST'].';port='.(\$_SERVER['DB_PORT']??3306), \$_SERVER['DB_USERNAME'], \$_SERVER['DB_PASSWORD']); echo 'ok'; } catch(Exception \$e) { exit(1); }" 2>/dev/null; then
            echo "[entrypoint] MySQL is ready!"
            break
        fi

        RETRY_COUNT=$((RETRY_COUNT + 1))
        echo "[entrypoint] MySQL not ready yet... (attempt ${RETRY_COUNT}/${MAX_RETRIES})"
        sleep 2
    done

    if [ $RETRY_COUNT -eq $MAX_RETRIES ]; then
        echo "[entrypoint] WARNING: Could not connect to MySQL after ${MAX_RETRIES} attempts."
        echo "[entrypoint] Continuing anyway - migrations may fail."
    fi
fi

# ---------------------------------------------------------------------------
# 2. Generate APP_KEY if not set
# ---------------------------------------------------------------------------
if [ -z "$APP_KEY" ] && ! grep -q "^APP_KEY=base64:" .env 2>/dev/null; then
    echo "[entrypoint] No APP_KEY found, generating one..."
    NEW_KEY="base64:$(openssl rand -base64 32)"
    sed -i "s|^APP_KEY=.*|APP_KEY=$NEW_KEY|" .env
    export APP_KEY="$NEW_KEY"
    echo "[entrypoint] APP_KEY generated successfully."
fi

# ---------------------------------------------------------------------------
# 3. Import base schema and run migrations
# ---------------------------------------------------------------------------
# Check if database is empty (no tables) - if so, import the base SQL
TABLE_COUNT=$(php -r "try { \$p=new PDO('mysql:host='.\$_SERVER['DB_HOST'].';port='.(\$_SERVER['DB_PORT']??3306).';dbname='.\$_SERVER['DB_DATABASE'], \$_SERVER['DB_USERNAME'], \$_SERVER['DB_PASSWORD']); echo \$p->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=\"'.\$_SERVER['DB_DATABASE'].'\"')->fetchColumn(); } catch(Exception \$e) { echo '0'; }" 2>/dev/null)

if [ "$TABLE_COUNT" = "0" ] && [ -f public/assets/install.sql ]; then
    echo "[entrypoint] Empty database detected. Importing base schema..."
    php -r "
        \$pdo = new PDO('mysql:host='.\$_SERVER['DB_HOST'].';port='.(\$_SERVER['DB_PORT']??3306).';dbname='.\$_SERVER['DB_DATABASE'], \$_SERVER['DB_USERNAME'], \$_SERVER['DB_PASSWORD']);
        \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        \$sql = file_get_contents('public/assets/install.sql');
        \$pdo->exec(\$sql);
        echo \"Base schema imported successfully.\n\";

        // Mark pre-existing migrations as complete so artisan migrate skips them
        \$batch = 1;
        \$dir = 'database/migrations';
        \$files = glob(\$dir . '/*.php');
        sort(\$files);
        foreach (\$files as \$file) {
            \$name = pathinfo(\$file, PATHINFO_FILENAME);
            // Only mark pre-2026 migrations (these match the SQL dump)
            if (preg_match('/^(2014|2019|2023|2024)_/', \$name)) {
                \$pdo->exec(\"INSERT INTO migrations (migration, batch) VALUES ('\$name', \$batch)\");
            }
        }
        echo \"Base migration records inserted.\n\";
    " 2>&1 || echo "[entrypoint] WARNING: Base schema import failed."
fi

echo "[entrypoint] Running database migrations..."
php artisan migrate --force 2>&1 || {
    echo "[entrypoint] WARNING: Migrations failed. The database may not be available."
    echo "[entrypoint] The application will start, but some features may not work."
}

# ---------------------------------------------------------------------------
# 3b. Run database seeders (idempotent - checks for existing data)
# ---------------------------------------------------------------------------
echo "[entrypoint] Running database seeders..."
php artisan db:seed --force 2>&1 || true
php artisan db:seed --class=TestUsersSeeder --force 2>&1 || true
php artisan db:seed --class=DemoCourseSeeder --force 2>&1 || true

# ---------------------------------------------------------------------------
# 4. Create storage symlink
# ---------------------------------------------------------------------------
echo "[entrypoint] Creating storage link..."
php artisan storage:link --force 2>/dev/null || true

# ---------------------------------------------------------------------------
# 5. Cache configuration, routes, and views for performance
# ---------------------------------------------------------------------------
echo "[entrypoint] Caching configuration..."
php artisan config:cache

echo "[entrypoint] Caching routes..."
php artisan route:cache 2>&1 || {
    echo "[entrypoint] WARNING: Route caching failed (likely duplicate route names). Skipping."
}

echo "[entrypoint] Caching views..."
php artisan view:cache 2>&1 || {
    echo "[entrypoint] WARNING: View caching failed. Skipping."
}

# ---------------------------------------------------------------------------
# 6. Ensure correct permissions after caching
# ---------------------------------------------------------------------------
chown -R www-data:www-data storage bootstrap/cache

# ---------------------------------------------------------------------------
# 7. Start Apache in the foreground
# ---------------------------------------------------------------------------
echo "============================================"
echo "  Academy LMS is ready!"
echo "  Listening on port 80"
echo "============================================"

exec apache2-foreground
