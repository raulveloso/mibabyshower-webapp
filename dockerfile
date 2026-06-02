# ==========================================
# ETAPA 1: Construcción de dependencias PHP
# ==========================================
FROM composer:2.7 AS vendor-builder
WORKDIR /app

# Copiamos solo los archivos de dependencias primero para aprovechar el caché
COPY composer.json composer.lock ./

# Añadimos --no-scripts para evitar que Laravel intente ejecutar Artisan prematuramente
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --ignore-platform-reqs --no-scripts

# ==========================================
# ETAPA 2: Construcción de assets (Frontend)
# ==========================================
FROM node:20-alpine AS frontend-builder
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# ==========================================
# ETAPA 3: Imagen Final de Producción
# ==========================================
FROM php:8.3-apache
WORKDIR /var/www/html

# 1. Instalamos extensiones requeridas
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    zip \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql intl zip opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 2. Habilitamos mod_rewrite y corregimos la sintaxis de ENV con el signo "="
RUN a2enmod rewrite
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 3. Copiamos el código fuente completo
COPY . .

# 4. Traemos la carpeta vendor limpia desde la ETAPA 1
COPY --from=vendor-builder /app/vendor/ ./vendor/

# 5. Traemos los assets compilados desde la ETAPA 2
COPY --from=frontend-builder /app/public/build/ ./public/build/

# 6. Permisos de seguridad estrictos
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage \
    && chmod -R 775 /var/www/html/bootstrap/cache
    
EXPOSE 80