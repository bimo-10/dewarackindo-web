#!/bin/bash

# Container initialization script for Laravel with SQLite
# This script runs during container startup to ensure database is ready

set -e

echo "🔧 Initializing Laravel container..."

# Function to wait for file system to be ready
wait_for_filesystem() {
    local max_attempts=30
    local attempt=1
    
    while [ $attempt -le $max_attempts ]; do
        if mkdir -p /var/www/html/database 2>/dev/null; then
            echo "✅ Filesystem is ready"
            break
        fi
        echo "⏳ Waiting for filesystem... (attempt $attempt/$max_attempts)"
        sleep 2
        ((attempt++))
    done
    
    if [ $attempt -gt $max_attempts ]; then
        echo "❌ Filesystem not ready after $max_attempts attempts"
        exit 1
    fi
}

# Wait for filesystem to be ready
wait_for_filesystem

# Ensure we're in the right directory
cd /var/www/html

# Create database directory with proper permissions
echo "📁 Setting up database directory..."
mkdir -p database
chmod 755 database

# Create SQLite database file if it doesn't exist
if [ ! -f "database/database.sqlite" ]; then
    echo "🗄️ Creating SQLite database file..."
    touch database/database.sqlite
    chmod 664 database/database.sqlite
    echo "✅ SQLite database file created at $(readlink -f database/database.sqlite)"
else
    echo "✅ SQLite database file already exists at $(readlink -f database/database.sqlite)"
fi

# Ensure proper ownership
chown -R www-data:www-data database/ || true

# Wait for Laravel to be ready
echo "⏳ Waiting for Laravel application to be ready..."
sleep 5

# Check if .env file exists
if [ ! -f ".env" ]; then
    echo "⚠️ .env file not found, copying from .env.example"
    cp .env.example .env
fi

# Generate app key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# Clear any existing caches
echo "🧹 Clearing caches..."
php artisan config:clear || true
php artisan cache:clear || true
php artisan view:clear || true

# Run migrations
echo "🗃️ Running database migrations..."
php artisan migrate --force || {
    echo "❌ Migration failed, checking database connection..."
    php artisan tinker --execute="DB::connection()->getPdo(); echo 'Database connection successful';" || {
        echo "❌ Database connection failed"
        exit 1
    }
}

# Seed database if tables are empty
echo "🌱 Checking if database seeding is needed..."
PRODUCT_COUNT=$(php artisan tinker --execute="echo App\\Models\\Product::count();" 2>/dev/null || echo "0")
if [ "$PRODUCT_COUNT" = "0" ] || [ "$PRODUCT_COUNT" = "" ]; then
    echo "🌱 Database is empty, seeding data..."
    php artisan db:seed --force || echo "⚠️ Seeding failed or no seeders found"
else
    echo "✅ Database already has data (${PRODUCT_COUNT} products found)"
fi

# Cache configuration for production
echo "⚡ Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set final permissions
chmod -R 755 storage bootstrap/cache

echo "✅ Container initialization completed!"
echo "📊 Database file size: $(du -h database/database.sqlite 2>/dev/null || echo 'N/A')"
echo "🔍 Database file permissions: $(ls -la database/database.sqlite 2>/dev/null || echo 'File not found')"