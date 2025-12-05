#!/bin/bash
set -e


mkdir -p /var/www/storage/logs
mkdir -p /var/www/storage/framework/cache
mkdir -p /var/www/storage/framework/sessions
mkdir -p /var/www/storage/framework/views
mkdir -p /var/www/bootstrap/cache


chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
chmod -R 777 /var/www/storage 2>/dev/null || true
chmod -R 777 /var/www/bootstrap/cache 2>/dev/null || true


chmod -R 777 /var/www/storage/logs 2>/dev/null || true
chmod -R 777 /var/www/storage/framework 2>/dev/null || true


exec "$@"

