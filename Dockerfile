# Utiliser une image de base avec PHP et Apache
FROM php:8.3-apache

# Activer le module Apache rewrite (pour les liens symboliques / .htaccess)
RUN a2enmod rewrite


# Installer des dépendances supplémentaires (ajout de curl pour Composer)
RUN apt-get update -qq && \
    apt-get install -qy \
    git \
    gnupg \
    unzip \
    zip \
    libzip-dev \
    curl \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev && \
    docker-php-ext-install zip

# Installer GD (avec support JPEG / FreeType)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install -j"$(nproc)" gd

# Installer des extensions PHP nécessaires
RUN docker-php-ext-install -j"$(nproc)" opcache pdo_mysql

# Installer Composer globalement
RUN curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php && \
    php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer && \
    rm /tmp/composer-setup.php

# Copier un fichier de configuration PHP personnalisé
COPY DOCKER_CONF/php.ini /usr/local/etc/php/conf.d/app.ini

# Configuration Apache pour permettre l'accès au dossier /var/www/html
RUN echo "<Directory /var/www/html>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
    </Directory>" > /etc/apache2/conf-available/app.conf \
    && a2enconf app

# Augmenter les timeouts Apache pour les gros uploads
RUN echo "Timeout 3600\n\
    KeepAliveTimeout 3600\n" > /etc/apache2/conf-available/timeout.conf \
    && a2enconf timeout

# Exposer le port 80
EXPOSE 80

# Démarrer Apache en premier plan
CMD ["apache2-foreground"]
