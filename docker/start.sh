#!/bin/sh
set -eu

su -s /bin/sh www-data -c 'php artisan migrate --force && php artisan db:seed --class=ProductSeeder --force'
exec apache2-foreground
