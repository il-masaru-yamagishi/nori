# syntax=docker/dockerfile:1.6
# check=error=true

ARG PHP_VERSION=8.1

FROM mirror.gcr.io/php:${PHP_VERSION}-cli

# Set up os
ENV DEBIAN_FRONTEND=noninteractive

# Set up php
RUN \
    --mount=type=bind,from=ghcr.io/mlocati/php-extension-installer:latest,source=/usr/bin/install-php-extensions,target=/usr/local/bin/install-php-extensions \
    --mount=type=cache,sharing=locked,target=/var/lib/apt \
    --mount=type=cache,target=/var/cache/apt \
    <<EOL
rm -f /etc/apt/apt.conf.d/docker-clean
echo 'Binary::apt::APT::Keep-Downloaded-Packages "true";' > /etc/apt/apt.conf.d/keep-cache
apt-get update
apt-get install -y --no-install-recommends default-mysql-client
install-php-extensions \
    @composer-2 \
    mysqli \
    pdo_mysql \
    xsl \
    redis \
    opcache \
    zip
EOL
