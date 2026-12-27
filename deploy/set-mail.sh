#!/usr/bin/env bash
# Runs on the server: asks for the mailbox password, saves SMTP settings and sends a test e-mail.
set -euo pipefail

APP=${APP:-/var/www/trening.mesiarm.sk}
export MAIL_ADDRESS=${1:-info@mesiarm.sk}
cd "$APP"

read -rsp "Heslo k schránke $MAIL_ADDRESS: " MAIL_SECRET
echo
export MAIL_SECRET

php <<'PHP'
<?php
$env = file_get_contents('.env');
$quote = fn (string $v) => '"'.addcslashes($v, "\\\"$").'"';
$values = [
    'MAIL_MAILER' => 'smtp',
    'MAIL_HOST' => 'smtp.exohosting.com',
    'MAIL_PORT' => '587',
    'MAIL_USERNAME' => $quote(getenv('MAIL_ADDRESS')),
    'MAIL_PASSWORD' => $quote(getenv('MAIL_SECRET')),
    'MAIL_FROM_ADDRESS' => $quote(getenv('MAIL_ADDRESS')),
];
foreach ($values as $key => $value) {
    $line = "$key=$value";
    $env = preg_replace_callback("/^$key=.*$/m", fn () => $line, $env, 1, $count);
    if (! $count) {
        $env = rtrim($env)."\n$line\n";
    }
}
file_put_contents('.env', $env);
PHP

unset MAIL_SECRET
runuser -u www-data -- php artisan config:cache
runuser -u www-data -- env XDG_CONFIG_HOME=/tmp php artisan tinker --execute="Illuminate\Support\Facades\Mail::raw('Odosielanie funguje.', fn (\$m) => \$m->to('$MAIL_ADDRESS')->subject('Silový denník: test'));"
echo "Ak vyššie nie je chyba, testovací e-mail odišiel na $MAIL_ADDRESS."
