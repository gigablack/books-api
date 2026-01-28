#!/bin/sh
set -e

# Ensure directories exist
mkdir -p /var/www/storage/certs
mkdir -p /var/www/storage/app

# Generate JWT keys if they don't exist
if [ ! -f /var/www/storage/certs/jwt-rsa-4096-private.pem ]; then
    echo "Generating JWT RSA keys..."
    php artisan jwt:generate-certs --dir=storage/certs --bits=4096 --no-interaction
    chown -R www-data:www-data /var/www/storage/certs
fi

# Wait for database to be ready
echo "Waiting for database..."
until php artisan db:show > /dev/null 2>&1; do
  echo "Database is unavailable - sleeping"
  sleep 2
done
echo "Database is up!"

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Seed database only once
if [ ! -f /var/www/storage/app/db_seeded ]; then
    echo "First start: Seeding database..."
    php artisan db:seed --force
    touch /var/www/storage/app/db_seeded
    echo "Database seeded successfully!"
fi

# Run the original command
exec "$@"
