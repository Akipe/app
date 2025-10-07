#!/bin/bash

/usr/bin/echo "Starting PHP container..."

# Composer dependencies installation
/usr/local/bin/composer install --working-dir /app

/usr/local/sbin/php-fpm
