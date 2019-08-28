FROM lorisleiva/laravel-docker

# Create app directory
WORKDIR /opt/app

EXPOSE 8000

CMD ["sh","-c","php artisan serve --host 0.0.0.0"]
