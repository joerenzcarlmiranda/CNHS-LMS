#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

mkdir -p database storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
touch database/database.sqlite

if [ ! -f vendor/autoload.php ]; then
  composer install
fi

if [ ! -d node_modules ]; then
  npm install
fi

if ! php artisan about >/dev/null 2>&1; then
  php artisan config:clear >/dev/null 2>&1 || true
fi

if ! grep -q '^APP_KEY=base64:' .env; then
  php artisan key:generate --force
fi

php artisan migrate --force

case "${1:-serve}" in
  serve)
    exec php artisan serve --host=0.0.0.0 --port=8000
    ;;
  vite)
    exec npm run dev -- --host 0.0.0.0 --port 5173
    ;;
  test)
    exec php artisan test
    ;;
  *)
    exec "$@"
    ;;
esac
