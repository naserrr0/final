FROM php:8.2-alpine

# تثبيت dependencies المطلوبة
RUN apk add --no-cache \
    git \
    unzip \
    nginx \
    supervisor \
    postgresql-dev \
    && docker-php-ext-install pdo pdo_pgsql

# تثبيت Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# تعيين مجلد العمل
WORKDIR /var/www/html

# نسخ ملفات المشروع
COPY . .

# تثبيت dependencies
RUN composer install --optimize-autoloader --no-dev

# تعديل الصلاحيات
RUN chown -R www-data:www-data /var/www/html/storage
RUN chmod -R 775 storage bootstrap/cache

# كشف البورت
EXPOSE 8000

# أمر التشغيل
CMD php artisan serve --host=0.0.0.0 --port=8000