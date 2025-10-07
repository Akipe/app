FROM php:fpm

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
    # XDebug config
    echo "xdebug.mode=debug" >> ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini && \
    echo "xdebug.start_with_request=trigger" >> ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini && \
    echo "xdebug.discover_client_host=1" >> ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini && \
    echo "xdebug.client_host=host.docker.internal" >> ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini && \
    echo "xdebug.client_port=9003" >> ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini && \
    echo "xdebug.idekey=PHPIDE" >> ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini && \
    # Space cleaner
    apt-get autoremove -y && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/* && \
    truncate -s 0 /var/log/*log

# xdebug port
EXPOSE 9003

# Install composer
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

COPY container/dev/php/start.sh /

RUN chown -R www-data:www-data /start.sh && \
    chmod +x /start.sh

ENTRYPOINT /start.sh
