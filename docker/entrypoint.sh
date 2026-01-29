#!/bin/sh
set -e

# Ensure directories exist
mkdir -p /var/www/storage/certs
mkdir -p /var/www/storage/app
mkdir -p /var/www/storage/logs
mkdir -p /var/www/storage/framework/cache
mkdir -p /var/www/storage/framework/sessions
mkdir -p /var/www/storage/framework/views

# Fix permissions for storage and cache
# Use 777 to allow writing from both container (www-data) and host user
chmod -R 777 /var/www/storage
chmod -R 777 /var/www/bootstrap/cache

# Generate JWT keys if they don't exist
if [ ! -f /var/www/storage/certs/jwt-rsa-4096-private.pem ]; then
    echo "Generating JWT RSA keys..."
    php artisan jwt:generate-certs --dir=storage/certs --bits=4096 --no-interaction
    chown -R www-data:www-data /var/www/storage/certs
fi

# Wait for database to be ready
echo "Waiting for database..."
until php artisan db:show; do
  echo "Database is unavailable - sleeping"
  sleep 2
done
echo "Database is up!"

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Seed database with robust verification
should_seed=0

# Check if seeding is needed
if [ ! -f /var/www/storage/app/db_seeded ]; then
    echo "First start: Seeding database..."
    should_seed=1
else
    # Verify existing data integrity
    echo "Checking existing data integrity..."
    AUTHOR_COUNT=$(php artisan tinker --execute="echo \App\Models\Author::count();" 2>/dev/null | tail -1)
    BOOK_COUNT=$(php artisan tinker --execute="echo \App\Models\Book::count();" 2>/dev/null | tail -1)
    
    if [ "${AUTHOR_COUNT:-0}" = "0" ] || [ "${BOOK_COUNT:-0}" = "0" ]; then
        echo "WARNING: Flag exists but database is empty (${AUTHOR_COUNT:-0} authors, ${BOOK_COUNT:-0} books)"
        echo "Flag may be corrupted - re-seeding database..."
        rm -f /var/www/storage/app/db_seeded
        should_seed=1
    else
        echo "Database already seeded. Skipping seeding process."
        echo "Existing data: ${AUTHOR_COUNT} authors and ${BOOK_COUNT} books"
    fi
fi

# Execute seeding if needed
if [ "$should_seed" = "1" ]; then
    echo "Starting database seeding process..."
    
    # Execute seeder with enhanced error handling
    if php artisan db:seed --force 2>&1; then
        # Verify seeding was successful before creating flag
        echo "Verifying seeded data..."
        AUTHOR_COUNT=$(php artisan tinker --execute="echo \App\Models\Author::count();" 2>/dev/null | tail -1)
        BOOK_COUNT=$(php artisan tinker --execute="echo \App\Models\Book::count();" 2>/dev/null | tail -1)
        
        if [ "${AUTHOR_COUNT:-0}" != "0" ] && [ "${BOOK_COUNT:-0}" != "0" ]; then
            # Only create flag if successful and data exists
            touch /var/www/storage/app/db_seeded
            echo "Database seeded successfully!"
            echo "Created ${AUTHOR_COUNT} authors and ${BOOK_COUNT} books"
        else
            echo "ERROR: Seeder ran but no data was created!"
            echo "This may indicate an issue with the seeder logic."
            exit 1
        fi
        
    else
        echo "ERROR: Database seeding failed!"
        echo "Container will continue but data may be incomplete."
        echo "Check logs for details and re-run seeding manually if needed."
        exit 1
    fi
fi

# Run the original command
exec "$@"
