ARG PHP_TAG=8.4.29-cli-trixie

FROM php:${PHP_TAG}

# renovate: datasource=github-tags depName=krakjoe/pcov extractVersion=^v(?<version>.+)$
ARG PCOV_VERSION=1.0.12

RUN --mount=type=cache,target=/var/cache/apt \
    apt-get update -q && \
    apt-get install -yq --no-install-recommends \
        git=1:2.47.3-0+deb13u1 \
        libicu-dev=76.1-4 \
        libjpeg62-turbo-dev=1:2.1.5-4 \
        libpng-dev=1.6.48-1+deb13u6 \
        libzip-dev=1.11.3-2 \
        unzip=6.0-29+deb13u1 && \
    rm -rf /var/lib/apt/lists/* && \
    pecl install "pcov-${PCOV_VERSION}" && \
    docker-php-ext-enable pcov && \
    docker-php-ext-configure gd --with-jpeg && \
    docker-php-ext-install -j4 intl gd zip

RUN echo 'memory_limit=512M' > /usr/local/etc/php/conf.d/docker-php-memlimit.ini

COPY --from=composer:2.11.4 /usr/bin/composer /usr/local/bin/composer

# Configure www-data user
ARG UID=1000
ARG GID=1000
RUN usermod --uid "$UID" www-data && groupmod --gid "$GID" www-data && chown www-data:www-data /var/www
USER ${UID}:${GID}
WORKDIR /var/www/html

HEALTHCHECK CMD ["php", "-r", "exit(gd_info()['JPEG Support'] && extension_loaded('intl') && extension_loaded('pcov') ? 0 : 1);"]
