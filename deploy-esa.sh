#!/bin/bash

# ESA Portal Deployment Script
# Run this script from the server (any directory)

echo "========================================="
echo "ESA Portal Deployment Script"
echo "========================================="
echo ""

PROJECT_DIR="$HOME/elearning"
BACKUP_DIR="$HOME/elearning.backup"

# Check if project directory exists
if [ ! -d "$PROJECT_DIR" ]; then
    echo "Error: $PROJECT_DIR not found"
    exit 1
fi

cd $PROJECT_DIR || { echo "Error: Cannot navigate to $PROJECT_DIR"; exit 1; }

echo "Step 1: Checking git repository health..."
if ! git fsck --quiet 2>/dev/null; then
    echo "Git repository is corrupted. Re-cloning..."
    cd ~
    mv elearning elearning.backup.$(date +%Y%m%d_%H%M%S)
    git clone git@github.com:Briccy6/esa-portal.git elearning

    # Restore .env, storage, and uploads from the latest backup
    LATEST_BACKUP=$(ls -td $HOME/elearning.backup.* 2>/dev/null | head -1)
    if [ -n "$LATEST_BACKUP" ]; then
        echo "Restoring .env, storage, and uploads from backup..."
        cp "$LATEST_BACKUP/.env" elearning/ 2>/dev/null || true
        cp -r "$LATEST_BACKUP/storage" elearning/ 2>/dev/null || true
        cp -r "$LATEST_BACKUP/public/uploads" elearning/public/ 2>/dev/null || true
    fi

    cd elearning
else
    echo "Step 1: Pulling latest changes from GitHub..."
    git fetch origin
    git reset --hard origin/master
fi

echo ""
echo "Step 2: Clearing Laravel caches..."
/opt/alt/php83/usr/bin/php artisan cache:clear
/opt/alt/php83/usr/bin/php artisan route:clear
/opt/alt/php83/usr/bin/php artisan config:clear
/opt/alt/php83/usr/bin/php artisan view:clear
/opt/alt/php83/usr/bin/php artisan optimize:clear

echo ""
echo "Step 3: Installing composer dependencies..."
/opt/alt/php83/usr/bin/php /usr/local/bin/composer install --no-dev --optimize-autoloader

echo ""
echo "Step 4: Optimizing configuration..."
/opt/alt/php83/usr/bin/php artisan config:cache
/opt/alt/php83/usr/bin/php artisan route:cache
/opt/alt/php83/usr/bin/php artisan view:cache

echo ""
echo "========================================="
echo "Deployment completed successfully!"
echo "========================================="
