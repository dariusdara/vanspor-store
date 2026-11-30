#!/usr/bin/env bash
# Vanspor Store – Hostinger dağıtım paketi oluşturur.
# Çıktı: dist/vanspor_package.zip (vanspor_app/ + public_html/) ve dist/install.php
set -euo pipefail
cd "$(dirname "$0")/.."
ROOT=$(pwd)
OUT="$ROOT/dist"; B="$OUT/build"
rm -rf "$OUT"; mkdir -p "$B/vanspor_app" "$B/public_html"
npm run build >/dev/null
tar -c --exclude=./node_modules --exclude=./tests --exclude=./dist --exclude=./deploy --exclude=./.git \
  --exclude=./.env --exclude='./database/*.sqlite' --exclude=./public --exclude='./storage/logs/*.log' \
  --exclude='./storage/framework/sessions/*' --exclude='./storage/framework/views/*' --exclude='./storage/framework/cache/data/*' \
  --exclude='./bootstrap/cache/*.php' --exclude=./vendor --exclude=./phpunit.xml --exclude=./.phpunit.result.cache . | tar -x -C "$B/vanspor_app"
( cd "$B/vanspor_app" && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction -q && find vendor -type d -name .git -prune -exec rm -rf {} + )
( cd public && tar -c --exclude=./uploads --exclude=./hot . ) | tar -x -C "$B/public_html"
# index.php: uygulama kardeş dizinde
sed -i "s#__DIR__.'/../storage/#__DIR__.'/../vanspor_app/storage/#; s#__DIR__.'/../vendor/#__DIR__.'/../vanspor_app/vendor/#; s#__DIR__.'/../bootstrap/#__DIR__.'/../vanspor_app/bootstrap/#" "$B/public_html/index.php"
cp deploy/public.htaccess "$B/public_html/.htaccess"
printf 'Require all denied\nDeny from all\n' > "$B/vanspor_app/.htaccess"
mkdir -p "$B/public_html/uploads"; touch "$B/public_html/uploads/.gitkeep"
( cd "$B" && zip -qr -9 "$OUT/vanspor_package.zip" vanspor_app public_html )
TOKEN=$(php -r 'echo bin2hex(random_bytes(24));')
sed "s/__INSTALL_TOKEN__/$TOKEN/" deploy/install.php > "$OUT/install.php"
echo "$TOKEN" > "$OUT/install_token.txt"
rm -rf "$B"
ls -lh "$OUT"
