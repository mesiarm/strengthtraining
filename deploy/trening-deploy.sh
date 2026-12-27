#!/usr/bin/env bash
# Installed as /usr/local/bin/trening-deploy.sh (root-owned; changes here are not applied automatically).
# Receives the release as a tar.gz on stdin. Everything from the repository runs as www-data.
set -euo pipefail

APP=/var/www/trening.mesiarm.sk
exec 9>/run/trening-deploy.lock
flock -w 300 9

install -d -o www-data -g www-data /var/cache/trening-composer
run() { runuser -u www-data -- env COMPOSER_HOME=/var/cache/trening-composer XDG_CONFIG_HOME=/tmp "$@"; }

release=$(mktemp -d)
trap 'rm -rf "$release"' EXIT
chown www-data:www-data "$release"
# Extracted completely before the app is touched, so a broken upload changes nothing.
run tar -xzf - -C "$release" --exclude=.env --exclude=storage --exclude=bootstrap/cache

cd "$APP"
run rm -rf app config database lang resources routes public/build
run cp -R "$release"/. .
run composer install --no-dev --optimize-autoloader --no-interaction --no-progress
run php artisan migrate --force
run php artisan optimize
systemctl reload php8.5-fpm
echo "Deployed."
