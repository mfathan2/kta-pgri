#!/bin/bash

# ==================================================
# FILAMENT PERFORMANCE OPTIMIZATION SCRIPT
# ==================================================

echo "🚀 Starting Filament Performance Optimization..."
echo ""

# 1. Cache Configuration
echo "📦 Caching configuration files..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan filament:optimize
echo "✅ Configuration cached"
echo ""

# 2. Optimize Composer Autoloader
echo "📚 Optimizing Composer autoloader..."
composer install --optimize-autoloader --no-dev --no-interaction
echo "✅ Composer optimized"
echo ""

# 3. Generate IDE Helper (untuk development, skip di production)
if [ "$APP_ENV" != "production" ]; then
    echo "🔧 Generating IDE helpers..."
    php artisan ide-helper:generate 2>/dev/null || echo "⚠️  IDE Helper not installed, skipping..."
    php artisan ide-helper:models -N 2>/dev/null || echo "⚠️  IDE Helper models not generated"
fi
echo ""

# 4. Permission Cache
echo "🔐 Caching permissions..."
php artisan permission:cache-reset
php artisan shield:generate --all --option=permissions --panel=admin --no-interaction
echo "✅ Permissions cached"
echo ""

# 5. Clear old caches
echo "🧹 Clearing old caches..."
php artisan optimize:clear
echo "✅ Old caches cleared"
echo ""

# 6. Re-cache everything
echo "♻️  Re-caching application..."
php artisan optimize
echo "✅ Application optimized"
echo ""

echo "✨ Optimization completed successfully!"
echo ""
echo "📝 Additional manual steps:"
echo "   1. Enable OPcache in php.ini"
echo "   2. Set CACHE_DRIVER=redis in .env"
echo "   3. Set QUEUE_CONNECTION=redis in .env"
echo "   4. Setup supervisor for queue workers"
echo "   5. Enable CDN for static assets"
echo ""
