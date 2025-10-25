#!/bin/bash

/usr/bin/echo "Starting PHP container..."

# Composer dependencies installation
/usr/local/bin/composer install --working-dir /app

# Running PHP-FPM in background
/usr/local/sbin/php-fpm
