FROM composer:latest

# Create app directory
WORKDIR /opt/app

EXPOSE 8000

CMD ["sh","-c","php artisan serve"]
