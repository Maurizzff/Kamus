#!/usr/bin/env bash
# ==============================================================================
# setup-mac.sh — Setup & jalankan KSBJ (backend Laravel + frontend Ionic) di macOS
#
# Database pakai SQLite (satu file: backend-ksbj/database/database.sqlite),
# jadi tidak perlu install / hosting MySQL.
#
# Cara pakai (dari folder root repo):
#   chmod +x setup-mac.sh
#   ./setup-mac.sh          # setup sekali (install dependency, buat DB, isi data)
#   ./setup-mac.sh run      # jalankan backend (port 8000) + frontend (port 5173)
# ==============================================================================
set -e
ROOT="$(cd "$(dirname "$0")" && pwd)"
BACKEND="$ROOT/backend-ksbj"
FRONTEND="$ROOT/myApp"

need() { command -v "$1" >/dev/null 2>&1; }

run_app() {
  echo "==> Backend:  http://127.0.0.1:8000/api"
  echo "==> Frontend: http://localhost:5173"
  echo "    (Ctrl+C untuk berhenti)"
  (cd "$BACKEND" && php artisan serve --host=127.0.0.1 --port=8000) &
  BACK_PID=$!
  trap 'kill $BACK_PID 2>/dev/null' EXIT INT TERM
  cd "$FRONTEND" && npm run dev
}

if [ "$1" = "run" ]; then
  run_app
  exit 0
fi

# 1. Tools: Homebrew, PHP, Composer, Node
if ! need brew; then
  echo "Homebrew belum ada. Install dulu:"
  echo '  /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"'
  exit 1
fi
need php      || brew install php
need composer || brew install composer
need node     || brew install node

# 2. Backend Laravel
echo "==> Setup backend"
cd "$BACKEND"
composer install --no-interaction
[ -f .env ] || cp .env.example .env
# Paksa pakai SQLite (hapus setting MySQL kalau ada)
sed -i '' -E 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env
sed -i '' -E 's/^(DB_HOST|DB_PORT|DB_DATABASE|DB_USERNAME|DB_PASSWORD)=/# \1=/' .env
grep -q '^APP_KEY=base64' .env || php artisan key:generate --force
touch database/database.sqlite
php artisan migrate:fresh --seed --force

# 3. Frontend Ionic
echo "==> Setup frontend"
cd "$FRONTEND"
npm install

echo ""
echo "Setup selesai. Jalankan aplikasi dengan:  ./setup-mac.sh run"
echo "Akun demo: joko.slang@jawa.id / password123"
