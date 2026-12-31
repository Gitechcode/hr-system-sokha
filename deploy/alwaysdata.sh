#!/usr/bin/env bash
set -euo pipefail

# One-command setup / update script for Alwaysdata (PHP 8.2+ & SQLite persistent disk)
# Usage:
#   bash deploy/alwaysdata.sh https://YOUR-NAME.alwaysdata.net

APP_URL_INPUT="${1:-}"

echo "==> Setting up Sokha HR System for Alwaysdata..."

if [ ! -f .env ]; then
  cp .env.example .env
  echo "==> Created .env from .env.example"
fi

# Configure production defaults in .env
php -r '
$url = $argv[1] ?? "";
$env = file_get_contents(".env");
$pairs = [
  "APP_NAME" => "\"HR System Sokha\"",
  "APP_ENV" => "production",
  "APP_DEBUG" => "false",
  "APP_TIMEZONE" => "Asia/Phnom_Penh",
  "DB_CONNECTION" => "sqlite",
];
if ($url !== "") {
  $pairs["APP_URL"] = rtrim($url, "/");
}
foreach ($pairs as $k => $v) {
  if (preg_match("/^" . preg_quote($k, "/") . "=.*/m", $env)) {
    $env = preg_replace("/^" . preg_quote($k, "/") . "=.*/m", $k . "=" . $v, $env);
  } else {
    $env .= "\n" . $k . "=" . $v;
  }
}
file_put_contents(".env", $env);
' "$APP_URL_INPUT"

# Ensure SQLite database file and writable directories exist
mkdir -p database public/uploads/checkins storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
touch database/database.sqlite
chmod 664 database/database.sqlite
chmod -R 775 storage bootstrap/cache public/uploads

# Install production PHP dependencies
if command -v composer >/dev/null 2>&1; then
  composer install --no-dev --optimize-autoloader --no-interaction
else
  echo "ERROR: composer not found. Make sure PHP 8.2+ & composer are enabled in Alwaysdata."
  exit 1
fi

# Generate APP_KEY only once
if ! grep -q "^APP_KEY=base64:" .env; then
  php artisan key:generate --force
fi

# Run migrations
php artisan migrate --force

# Seed initial demo data only if no users exist yet
USER_COUNT="$(php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo App\Models\User::count();
')"
if [ "${USER_COUNT:-0}" = "0" ]; then
  echo "==> Seeding demo company, staff, shifts, holidays & KPIs..."
  php artisan db:seed --force
fi

# Optimize caches
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ""
echo "✅ Deployment complete!"
echo "   Set Alwaysdata Web > Sites > Edit > Working directory / Root directory to:"
echo "   $(pwd)/public"
echo ""
echo "   Demo login:"
echo "   - Admin:   admin@hrsystem.local / password"
echo "   - Officer: officer@hrsystem.local / password"
echo "   (Remember to change these passwords after first login!)"
