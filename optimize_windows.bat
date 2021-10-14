composer dump-autoload --optimize
composer install --optimize-autoloader --no-dev
composer update --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
