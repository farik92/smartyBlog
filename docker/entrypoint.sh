#!/usr/bin/env sh
set -e

mkdir -p /var/www/html/var/compile/smarty
chown -R www-data:www-data /var/www/html/var

exec "$@"
