FROM php:alpine

COPY --from=composer /usr/bin/composer /usr/bin/composer

# Create app directory
WORKDIR /opt/app

EXPOSE 8000

CMD ["sh","-c","php artisan serve"]
