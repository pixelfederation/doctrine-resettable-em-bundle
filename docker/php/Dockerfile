ARG PHP_VERSION

FROM php:${PHP_VERSION}-cli

RUN apt-get update && apt-get install -y git-core libonig-dev libtool zlib1g-dev libzip-dev zip unzip
RUN docker-php-ext-install zip pdo_mysql
# the PHP 8.6 images no longer ship mbstring, which PHPUnit and Psalm require
RUN php -m | grep -qx mbstring || docker-php-ext-install mbstring

# PIE (PHP Installer for Extensions) replaces pecl, which the PHP 8.6 images no longer ship
ARG PIE_VERSION=1.6.1
ARG PIE_SHA256=e99400532e25cd3b65cb7b6688df93c9296a689f01bb0a4471869a3cbbac83ba
# a Composer version constraint of phpredis/phpredis, overridden per PHP version in docker-compose.yml
ARG PHPREDIS_VERSION=6.3.0

RUN curl -sSfL -o /usr/local/bin/pie "https://github.com/php/pie/releases/download/${PIE_VERSION}/pie.phar" && \
    echo "${PIE_SHA256}  /usr/local/bin/pie" | sha256sum -c - && \
    chmod +x /usr/local/bin/pie && \
    pie install "phpredis/phpredis:${PHPREDIS_VERSION}"

RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" && \
    php -r "if (hash_file('SHA384', 'composer-setup.php') === trim(file_get_contents('https://composer.github.io/installer.sig'))) { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); } echo PHP_EOL;" && \
    php composer-setup.php && \
    mv composer.phar /usr/local/bin/composer && \
    unlink composer-setup.php

RUN echo "memory_limit=512M" > /usr/local/etc/php/conf.d/php-memory-limit.ini

WORKDIR /srv/www

# the repo is mounted from the host, so git needs it marked as safe for every user
RUN git config --system --add safe.directory /srv/www

# same UID/GID as the host user, so files written by `docker exec -u www-data` stay owned by the host user;
# docker-compose.yml passes USER_ID/USER_GROUP_ID, -o allows IDs that the image already uses (e.g. GID 20 on macOS)
ARG USER_ID=1000
ARG USER_GROUP_ID=1000
# the home dir /var/www (composer cache and config) is owned by root in the PHP images
RUN groupmod -o -g "${USER_GROUP_ID}" www-data && \
    usermod -o -u "${USER_ID}" -g "${USER_GROUP_ID}" www-data && \
    chown -R www-data:www-data /var/www

CMD ["tail", "-f", "/dev/null"]
