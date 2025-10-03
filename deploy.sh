#!/bin/bash

# Deployment script for Laravel application with SQLite database
# This script ensures the database file exists and migrations are run

set -e  # Exit on any error

echo "🚀 Starting Laravel deployment..."

# Check if we're in the correct directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: artisan file not found. Make sure you're in the Laravel root directory."
    exit 1
fi

# Create database directory if it doesn't exist
echo "📁 Creating database directory..."
mkdir -p database

# Create SQLite database file if it doesn't exist
if [ ! -f "database/database.sqlite" ]; then
    echo "🗄️ Creating SQLite database file..."
    touch database/database.sqlite
    echo "✅ SQLite database file created"
else
    echo "✅ SQLite database file already exists"
fi

# Set proper permissions for SQLite database
echo "🔒 Setting database permissions..."
chmod 664 database/database.sqlite
chown www-data:www-data database/database.sqlite 2>/dev/null || true

# Install dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader

# Clear and cache configuration
echo "⚙️ Optimizing Laravel configuration..."
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run database migrations
echo "🗃️ Running database migrations..."
php artisan migrate --force

# Seed the database if needed
echo "🌱 Seeding database..."
php artisan db:seed --force --class=CategorySeeder || echo "CategorySeeder not found, skipping..."
php artisan db:seed --force --class=ProductSeeder || echo "ProductSeeder not found, skipping..."
php artisan db:seed --force --class=BlogPostSeeder || echo "BlogPostSeeder not found, skipping..."
php artisan db:seed --force --class=TestimonialSeeder || echo "TestimonialSeeder not found, skipping..."

# Generate sitemap
echo "🗺️ Generating sitemap..."
php artisan sitemap:generate || echo "Sitemap generation command not found, skipping..."

# Clear application cache
echo "🧹 Clearing application cache..."
php artisan cache:clear

# Build assets if needed
if [ -f "package.json" ]; then
    echo "🏗️ Building frontend assets..."
    npm ci
    npm run build
fi

# Set proper permissions for storage and bootstrap/cache
echo "🔒 Setting proper permissions..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

echo "✅ Deployment completed successfully!"
echo "🌐 Your Laravel application is ready to serve!"