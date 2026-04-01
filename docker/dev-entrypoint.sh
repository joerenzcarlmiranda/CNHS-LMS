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

if [ ! -x node_modules/.bin/vite ]; then
  npm install
fi

command="${1:-serve}"

if [ "$command" != "vite" ]; then
  if ! php artisan about >/dev/null 2>&1; then
    php artisan config:clear >/dev/null 2>&1 || true
  fi

  current_app_key="$(grep -E '^APP_KEY=' .env | tail -n1 | cut -d= -f2- || true)"

  app_key_is_valid() {
    local key="${1:-}"

    if [ -z "$key" ]; then
      return 1
    fi

    php -r '
      $key = $argv[1] ?? "";

      if (! str_starts_with($key, "base64:")) {
          exit(1);
      }

      $decoded = base64_decode(substr($key, 7), true);

      exit($decoded !== false && strlen($decoded) === 32 ? 0 : 1);
    ' "$key"
  }

  generate_app_key() {
    php -r 'echo "base64:".base64_encode(random_bytes(32));'
  }

  if ! app_key_is_valid "$current_app_key"; then
    new_app_key="$(generate_app_key)"

    if grep -q '^APP_KEY=' .env; then
      sed -i "s#^APP_KEY=.*#APP_KEY=$new_app_key#" .env
    else
      printf '\nAPP_KEY=%s\n' "$new_app_key" >> .env
    fi

    php artisan config:clear >/dev/null 2>&1 || true
  fi

  php artisan migrate --force
fi

case "$command" in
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
