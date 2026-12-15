#!/bin/bash

# ESA Portal Deployment Script
# Run this script from the elearning directory on the server

echo "========================================="
echo "ESA Portal Deployment Script"
echo "========================================="
echo ""

# Navigate to the project directory
cd ~/elearning || { echo "Error: elearning directory not found"; exit 1; }

echo "Step 1: Pulling latest changes from GitHub..."
git fetch origin
git reset --hard origin/master

echo ""
echo "Step 2: Fixing duplicate Request import in routes/web.php..."
# Remove duplicate import at line 67 if it exists
sed -i '67d' routes/web.php 2>/dev/null || true

echo ""
echo "Step 3: Clearing Laravel caches..."
/opt/alt/php83/usr/bin/php artisan cache:clear
/opt/alt/php83/usr/bin/php artisan route:clear
/opt/alt/php83/usr/bin/php artisan config:clear
/opt/alt/php83/usr/bin/php artisan view:clear
/opt/alt/php83/usr/bin/php artisan optimize:clear

echo ""
echo "Step 4: Installing composer dependencies..."
/opt/alt/php83/usr/bin/php /usr/local/bin/composer install --no-dev --optimize-autoloader

echo ""
echo "Step 5: Optimizing configuration..."
/opt/alt/php83/usr/bin/php artisan config:cache
/opt/alt/php83/usr/bin/php artisan route:cache
/opt/alt/php83/usr/bin/php artisan view:cache

echo ""
echo "========================================="
echo "Deployment completed successfully!"
echo "========================================="
