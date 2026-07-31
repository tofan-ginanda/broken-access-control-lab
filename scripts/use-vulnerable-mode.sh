#!/usr/bin/env sh
set -eu

if [ ! -f .env ]; then
  echo "File .env tidak ditemukan. Salin .env.example terlebih dahulu." >&2
  exit 1
fi

if grep -q '^LAB_MODE=' .env; then
  sed -i.bak 's/^LAB_MODE=.*/LAB_MODE=vulnerable/' .env
  rm -f .env.bak
else
  printf '\nLAB_MODE=vulnerable\n' >> .env
fi

php artisan config:clear
echo "Mode aktif: vulnerable"
