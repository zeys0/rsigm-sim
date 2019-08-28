FROM php:alpine

RUN docker-php-ext-install pdo pdo_mysql pdo_pgsql

# Create app directory
WORKDIR /opt/app

EXPOSE 8000

CMD ["sh","-c","php artisan serve --host 0.0.0.0"]
