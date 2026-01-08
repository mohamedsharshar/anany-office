#!/bin/bash

# ===========================================
# Anany Office - Production Deployment Script
# ===========================================
# Version: 1.1.0
# Last Updated: January 2026
# ===========================================

set -e  # Exit on error

echo "=========================================="
echo "🚀 Anany Office - Starting Deployment"
echo "=========================================="

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: artisan file not found. Are you in the Laravel root directory?"
    exit 1
fi

# Check PHP version
PHP_VERSION=$(php -r "echo PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION;")
echo "📌 PHP Version: $PHP_VERSION"

# Install composer dependencies (production only)
echo ""
echo "📦 Step 1/8: Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# Clear old caches
echo ""
echo "🧹 Step 2/8: Clearing old caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run migrations
echo ""
echo "🗄️ Step 3/8: Running database migrations..."
php artisan migrate --force

# Seed roles and permissions (important for auth system!)
echo ""
echo "👥 Step 4/8: Seeding roles and permissions..."
php artisan db:seed --class=RolesAndPermissionsSeeder --force

# Optimize for production
echo ""
echo "⚡ Step 5/8: Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan optimize

# Create storage link if not exists
echo ""
echo "🔗 Step 6/8: Creating storage link..."
php artisan storage:link --force 2>/dev/null || true

# Set permissions
echo ""
echo "🔐 Step 7/8: Setting permissions..."
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Final checks
echo ""
echo "✅ Step 8/8: Running final checks..."

# Check if APP_DEBUG is false
if grep -q "APP_DEBUG=true" .env 2>/dev/null; then
    echo "⚠️  Warning: APP_DEBUG is set to true. Consider setting it to false for production."
fi

# Check if APP_ENV is production
if ! grep -q "APP_ENV=production" .env 2>/dev/null; then
    echo "⚠️  Warning: APP_ENV is not set to production."
fi

echo ""
echo "=========================================="
echo "✅ Deployment completed successfully!"
echo "=========================================="
echo ""
echo "📋 Post-deployment checklist:"
echo "   - Verify APP_DEBUG=false in .env"
echo "   - Verify APP_ENV=production in .env"
echo "   - Test login functionality"
echo "   - Test admin registration at /admin-register-secret-2025"
echo "   - Check storage permissions"
echo ""
