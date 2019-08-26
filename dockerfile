FROM php:alpine

# Create app directory
WORKDIR /opt/app

EXPOSE 8000

CMD ["sh","-c","pwd && php artisan serve"]
