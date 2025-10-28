FROM php:8.3-fpm

# Install PHP extensions
RUN apt-get update && apt-get install -y \
        zlib1g-dev \
        libzip-dev \
        unzip \
        sqlite3 \
        libldap2-dev && \
    pecl install \
        xdebug \
        igbinary \
        msgpack && \
    docker-php-ext-install \
        zip \
        ldap && \
    docker-php-ext-enable \
        xdebug \
        igbinary \
        ldap \
        msgpack && \
    # git
    apt-get install -y \
        git && \
    # Space cleaner
    apt-get autoremove -y && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/* && \
    truncate -s 0 /var/log/*log

COPY container/dev/php/docker-php-ext-xdebug.ini ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini
COPY container/dev/php/docker.conf /usr/local/etc/php-fpm.d/docker.conf

# xdebug port
EXPOSE 9003

# Install composer
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

COPY container/dev/php/entrypoint.sh /

RUN chown -R www-data:www-data /entrypoint.sh && \
    chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
