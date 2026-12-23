#!/usr/bin/env bash
# Optional helper for cPanel accounts with SSH access.
# Run from the folder containing the uploaded Laravel project (e.g. ~/garments-store).

set -e

echo "=== Aurelia Atelier cPanel Setup ==="

if [ ! -f .env ]; then
    cp deploy/cpanel/.env.cpanel.example .env
    echo "Created .env from template. Edit DB_* and MAIL_* and APP_URL before continuing."
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate
fi

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs public/uploads
chmod -R 775 storage bootstrap/cache public/uploads

# If vendor/ was not included in the upload, install production dependencies
if [ ! -d vendor ]; then
    composer install --no-dev --optimize-autoloader
fi

# Only run if the database in .env is already created and empty
php artisan migrate --force

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "=== Setup complete. ==="
echo "Set your domain Document Root to: $(pwd)/public"
