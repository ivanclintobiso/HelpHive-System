#!/bin/sh
set -e

# Render sets PORT. Apache must listen on it.
PORT="${PORT:-10000}"
sed -i "s/Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Write the database and mail settings from environment variables, so no
# secrets are stored in the image.
php -r '
$settings = [
    "DB_HOST" => getenv("DB_HOST") ?: "localhost",
    "DB_USER" => getenv("DB_USER") ?: "root",
    "DB_PASSWORD" => getenv("DB_PASSWORD") ?: "",
    "DB_NAME" => getenv("DB_NAME") ?: "helphive",
    "MAIL_USERNAME" => getenv("MAIL_USERNAME") ?: "",
    "MAIL_APP_PASSWORD" => getenv("MAIL_APP_PASSWORD") ?: "",
    "GOOGLE_CLIENT_ID" => getenv("GOOGLE_CLIENT_ID") ?: "",
    "GOOGLE_CLIENT_SECRET" => getenv("GOOGLE_CLIENT_SECRET") ?: "",
];
$lines = ["<?php"];
foreach ($settings as $name => $value) {
    $lines[] = "define(" . var_export($name, true) . ", " . var_export($value, true) . ");";
}
file_put_contents("/var/www/app/backend/settings/private-settings.php", implode("\n", $lines) . "\n");
'
chown www-data:www-data /var/www/app/backend/settings/private-settings.php
chmod 640 /var/www/app/backend/settings/private-settings.php

exec "$@"
