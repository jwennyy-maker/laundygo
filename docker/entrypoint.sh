#!/bin/bash
cd /var/www/html
if [ ! -f vendor/autoload.php ]; then
  rm -rf /tmp/app
  composer create-project laravel/laravel:^12.0 /tmp/app --no-interaction || { echo "composer create-project GAGAL"; exit 1; }
  cp -a /tmp/app/. . && cp -a /overlay/. .
  sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=mysql/; s/^# *DB_HOST=.*/DB_HOST=db/; s/^# *DB_PORT=.*/DB_PORT=3306/; s/^# *DB_DATABASE=.*/DB_DATABASE=laundrygo/; s/^# *DB_USERNAME=.*/DB_USERNAME=laundrygo/; s/^# *DB_PASSWORD=.*/DB_PASSWORD=secret/; s/^APP_NAME=.*/APP_NAME=LaundryGo/' .env
  php artisan key:generate
fi
until php artisan migrate --force; do echo "tunggu MySQL..."; sleep 3; done
[ -f .seeded ] || { php artisan db:seed --force && touch .seeded; }
php artisan storage:link || true
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground