FROM php:8.2-fpm

# Установка системных зависимостей
RUN apt-get update && apt-get install -y \
    nodejs \
    npm \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    mariadb-client \
    netcat-openbsd \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Установка Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/shopbox

# Копируем только composer.* для кэша зависимостей
COPY composer.* ./

# Копируем остальные файлы проекта (artisan и т.д.)
COPY . ./

# Копируем и даем права на выполнение скрипту ожидания БД
COPY wait-for-it.sh /usr/local/bin/wait-for-it.sh
RUN chmod +x /usr/local/bin/wait-for-it.sh

# Установка зависимостей Laravel
RUN composer install --ignore-platform-reqs --no-interaction --prefer-dist

# Установка frontend-зависимостей и сборка проекта (например, Breeze / Tailwind / Vite)
RUN npm install && npm run build

# Права на storage и bootstrap/cache
RUN chown -R www-data:www-data /var/www/shopbox/storage /var/www/shopbox/bootstrap/cache

# Автоматически: ждём БД, делаем key:generate, migrate, стартуем сервер Laravel
CMD /usr/local/bin/wait-for-it.sh db:3306 -- \
    sh -c "php artisan key:generate --force && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"
