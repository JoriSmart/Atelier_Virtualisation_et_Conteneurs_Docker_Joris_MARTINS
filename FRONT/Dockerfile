# Dockerfile multi-étapes - Frontend PHP Apache

# Étape 1: Builder
FROM php:8.2-apache as builder

WORKDIR /app
RUN apt-get update && apt-get install -y --no-install-recommends \
    libcurl4-openssl-dev \
    && docker-php-ext-install curl \
    && rm -rf /var/lib/apt/lists/*

COPY www/ ./


# Étape 2: Runtime
FROM php:8.2-apache

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y --no-install-recommends \
    libcurl3-gnutls \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite

COPY --from=builder /app/* .
COPY --from=builder /usr/local/lib/php/extensions /usr/local/lib/php/extensions
COPY --from=builder /app/apache-config.conf /etc/apache2/sites-available/000-default.conf

RUN a2enmod headers

ENV API_HOST=api \
    API_PORT=5000 \
    API_PROTOCOL=http

EXPOSE 80

CMD ["apache2-foreground"]
