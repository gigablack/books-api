#!/bin/sh
set -e

# Ensure certs directory exists
mkdir -p /var/www/storage/certs

# Generate JWT keys if they don't exist
if [ ! -f /var/www/storage/certs/jwt-rsa-4096-private.pem ]; then
    echo "Generating JWT RSA keys..."
    php artisan jwt:generate-certs --dir=storage/certs --bits=4096 --no-interaction
    chown -R www-data:www-data /var/www/storage/certs
fi

# Run the original command
exec "$@"
