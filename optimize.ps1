# ==================================================
# FILAMENT PERFORMANCE OPTIMIZATION SCRIPT (Windows)
# ==================================================

Write-Host "🚀 Starting Filament Performance Optimization..." -ForegroundColor Green
Write-Host ""

# 1. Cache Configuration
Write-Host "📦 Caching configuration files..." -ForegroundColor Yellow
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan filament:optimize
Write-Host "✅ Configuration cached" -ForegroundColor Green
Write-Host ""

# 2. Optimize Composer Autoloader
Write-Host "📚 Optimizing Composer autoloader..." -ForegroundColor Yellow
composer install --optimize-autoloader --no-dev --no-interaction
Write-Host "✅ Composer optimized" -ForegroundColor Green
Write-Host ""

# 3. Permission Cache
Write-Host "🔐 Caching permissions..." -ForegroundColor Yellow
php artisan permission:cache-reset
Write-Host "✅ Permissions cached" -ForegroundColor Green
Write-Host ""

# 4. Clear old caches
Write-Host "🧹 Clearing old caches..." -ForegroundColor Yellow
php artisan optimize:clear
Write-Host "✅ Old caches cleared" -ForegroundColor Green
Write-Host ""

# 5. Re-cache everything
Write-Host "♻️  Re-caching application..." -ForegroundColor Yellow
php artisan optimize
Write-Host "✅ Application optimized" -ForegroundColor Green
Write-Host ""

Write-Host "✨ Optimization completed successfully!" -ForegroundColor Green
Write-Host ""
Write-Host "📝 Additional manual steps:" -ForegroundColor Cyan
Write-Host "   1. Enable OPcache in php.ini" -ForegroundColor White
Write-Host "   2. Set CACHE_DRIVER=redis in .env" -ForegroundColor White
Write-Host "   3. Set QUEUE_CONNECTION=redis in .env" -ForegroundColor White
Write-Host "   4. Setup supervisor for queue workers" -ForegroundColor White
Write-Host "   5. Enable CDN for static assets" -ForegroundColor White
Write-Host ""
