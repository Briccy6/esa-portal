#!/bin/bash

# PERMANENT FIX: ESA Portal Deployment Script
# This script handles git corruption automatically by re-cloning when needed
# Run this from ANY directory on the server

set -e  # Exit on any error

echo "========================================="
echo "ESA Portal Deployment (Permanent Fix)"
echo "========================================="
echo ""

PROJECT_DIR="$HOME/elearning"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)

# Function to check if git is healthy
is_git_healthy() {
    cd "$PROJECT_DIR" 2>/dev/null || return 1
    git fsck --quiet 2>/dev/null
    return $?
}

# Function to backup and re-clone
reclone_project() {
    echo "Git repository is corrupted. Performing re-clone..."
    cd "$HOME"

    # Backup current directory
    BACKUP_NAME="elearning.backup.$TIMESTAMP"
    mv elearning "$BACKUP_NAME"
    echo "Backed up to: $BACKUP_NAME"

    # Clone fresh
    git clone git@github.com:Briccy6/esa-portal.git elearning
    echo "Re-cloned successfully"

    # Restore critical files
    echo "Restoring .env, storage, and uploads..."
    cp "$BACKUP_NAME/.env" elearning/ 2>/dev/null || echo "Warning: .env not found in backup"
    cp -r "$BACKUP_NAME/storage" elearning/ 2>/dev/null || echo "Warning: storage not found in backup"
    cp -r "$BACKUP_NAME/public/uploads" elearning/public/ 2>/dev/null || echo "Warning: uploads not found in backup"

    # Restore any other custom files you might have
    [ -f "$BACKUP_NAME/artisan" ] && cp "$BACKUP_NAME/artisan" elearning/ 2>/dev/null || true

    cd elearning
}

# Main deployment logic
if [ ! -d "$PROJECT_DIR" ]; then
    echo "Project directory not found. Cloning fresh..."
    cd "$HOME"
    git clone git@github.com:Briccy6/esa-portal.git elearning
    cd elearning
else
    # Check git health
    if ! is_git_healthy; then
        reclone_project
    else
        echo "Git repository is healthy. Pulling latest changes..."
        cd "$PROJECT_DIR"
        git fetch origin
        git reset --hard origin/master
    fi
fi

echo ""
echo "Step 2: Clearing all Laravel caches..."
/opt/alt/php83/usr/bin/php artisan cache:clear
/opt/alt/php83/usr/bin/php artisan route:clear
/opt/alt/php83/usr/bin/php artisan config:clear
/opt/alt/php83/usr/bin/php artisan view:clear
/opt/alt/php83/usr/bin/php artisan optimize:clear

echo ""
echo "Step 3: Installing/updating composer dependencies..."
/opt/alt/php83/usr/bin/php /usr/local/bin/composer install --no-dev --optimize-autoloader

echo ""
echo "Step 4: Optimizing configuration..."
/opt/alt/php83/usr/bin/php artisan config:cache
/opt/alt/php83/usr/bin/php artisan route:cache
/opt/alt/php83/usr/bin/php artisan view:cache

echo ""
echo "========================================="
echo "✓ Deployment completed successfully!"
echo "========================================="
echo ""
echo "You can now access your application."
