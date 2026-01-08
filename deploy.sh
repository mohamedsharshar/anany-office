#!/bin/bash

# Laravel Production Deployment Script

echo "🚀 Starting deployment..."

# Install composer dependencies (production only)
echo "📦 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# Clear old caches
echo "🧹 Clearing old caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run migrations
echo "🗄️ Running migrations..."
php artisan migrate --force

# Seed roles and permissions (important!)
echo "👥 Seeding roles and permissions..."
php artisan db:seed --class=RolesAndPermissionsSeeder --force

# Optimize for production
echo "⚡ Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan optimize

# Create storage link if not exists
echo "🔗 Creating storage link..."
php artisan storage:link --force 2>/dev/null || true

# Set permissions
echo "🔐 Setting permissions..."
chmod -R 775 storage bootstrap/cache

echo "✅ Deployment completed successfully!"
