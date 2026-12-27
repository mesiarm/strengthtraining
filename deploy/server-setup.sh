#!/usr/bin/env bash
# Runs on the server, from the app directory. Safe to repeat.
set -euo pipefail

APP=/var/www/trening.mesiarm.sk
DOMAIN=trening.mesiarm.sk
cd "$APP"

if [ ! -f .env ]; then
    DB_PASS=$(openssl rand -hex 24)
    mysql <<SQL
CREATE DATABASE IF NOT EXISTS trening CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'trening'@'localhost' IDENTIFIED BY '$DB_PASS';
ALTER USER 'trening'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON trening.* TO 'trening'@'localhost';
SQL
    umask 027
    cat > .env <<ENV
APP_NAME="Silový denník"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://$DOMAIN
APP_LOCALE=sk
APP_FALLBACK_LOCALE=en

LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=warning

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_DATABASE=trening
DB_USERNAME=trening
DB_PASSWORD=$DB_PASS

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync

# Fill in to send real e-mails (password reset), then run: php artisan config:cache
MAIL_MAILER=log
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=info@mesiarm.sk
MAIL_FROM_NAME="Silový denník"
ENV
    chgrp www-data .env
    umask 022
fi

COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction --quiet
chmod -R a+rX app bootstrap config database lang public resources routes vendor
grep -q '^APP_KEY=base64:' .env || php artisan key:generate --force
chown -R www-data:www-data storage bootstrap/cache
runuser -u www-data -- php artisan migrate --force
runuser -u www-data -- php artisan optimize

if [ ! -f /etc/nginx/sites-available/$DOMAIN ]; then
    cp deploy/nginx.conf /etc/nginx/sites-available/$DOMAIN
    ln -s /etc/nginx/sites-available/$DOMAIN /etc/nginx/sites-enabled/$DOMAIN
    nginx -t
    systemctl reload nginx
    certbot --nginx -d "$DOMAIN" --non-interactive --redirect
fi
systemctl reload php8.5-fpm

# The automatic deploy (trening-deploy.sh) works as www-data, so it must own the app; .env stays root's.
find . -path ./.env -prune -o -exec chown -h www-data:www-data {} +
