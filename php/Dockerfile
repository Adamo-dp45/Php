FROM php:8.3.30-apache-trixie

RUN apt-get update \
    && apt-get install -y curl zlib1g-dev g++ git libicu-dev zip libzip-dev \
    && pecl install apcu \
    && docker-php-ext-install pdo pdo_mysql intl opcache \
    && docker-php-ext-enable apcu \
    && docker-php-ext-configure zip \
    && docker-php-ext-install zip

RUN a2enmod rewrite

WORKDIR /var/www

COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Permet d'utiliser la commande symfony dans le terminal
RUN curl -1sLf 'https://dl.cloudsmith.io/public/symfony/stable/setup.deb.sh' | bash && \
    apt-get update && \
    apt-get install -y symfony-cli


## Node

# FROM node:20-alpine
# WORKDIR /app -- Le dossier de travail dans le conteneur
# COPY package*.json ./ -- On copie d'abord uniquement les fichiers de dépendances
# RUN npm install -- Pour installer des dépendances, sera mise en cache tant que 'package.json' ne change pas
# COPY . . -- On copie le reste du code
# EXPOSE 3000 -- Le port utilisé par l'application
# CMD ["node", "server.js"] -- La commande de démarrage