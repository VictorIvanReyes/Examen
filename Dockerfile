# Usamos una imagen oficial de PHP con Apache/Nginx optimizada
FROM php:8.4-fpm-alpine

# Instalar dependencias del sistema y extensiones de PHP necesarias para Laravel
RUN apk add --no-cache nginx supervisor curl libpng-dev libxml2-dev zip unzip oniguruma-dev postgresql-dev
RUN docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar el directorio de trabajo
WORKDIR /var/www

# Copiar los archivos del proyecto
COPY . .

# Instalar dependencias de Laravel
RUN composer install --no-interaction --optimize-autoloader --no-dev --ignore-platform-reqs

# Asegurar permisos correctos para Laravel
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Exponer el puerto que usa Render
EXPOSE 80

# Comando para iniciar la aplicación (Render manejará el puerto de forma automática)
CMD ["sh", "-c", "php artisan serve --host=0.0.0.0 --port=${PORT:-80}"]