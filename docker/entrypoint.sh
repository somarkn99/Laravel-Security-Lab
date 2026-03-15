#!/bin/bash
# ============================================================
# SECURITY TRAINING LAB - Docker entrypoint
# ============================================================

# Wait for MySQL to be ready (poll instead of blind sleep)
echo "Waiting for database..."
until php -r "new PDO('mysql:host=db;port=3306;dbname=security_lab', 'lab_user', 'lab_password');" 2>/dev/null; do
    sleep 2
done
echo "Database is ready."

cd /var/www/html

# Only generate key if not already set to a real value
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=" ]; then
    php artisan key:generate --force
fi

# Run migrations
php artisan migrate --force

# Only seed if the users table is empty
USER_COUNT=$(php artisan tinker --execute="echo App\Models\User::count();" 2>/dev/null | tail -1)
if [ "$USER_COUNT" = "0" ] || [ -z "$USER_COUNT" ]; then
    echo "Seeding database..."
    php artisan db:seed --force
else
    echo "Database already seeded, skipping."
fi

# Start Apache
exec apache2-foreground
