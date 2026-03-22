#!/bin/bash

# Magento 2 Deployment Script

echo "🛠️ Enabling Maintenance Mode..."
php bin/magento maintenance:enable

echo "🚀 Running Setup Upgrade..."
php bin/magento setup:upgrade --keep-generated

echo "📦 Compiling DI..."
php bin/magento setup:di:compile

echo "🎨 Deploying Static Content..."
    php bin/magento setup:static-content:deploy -f

echo "📂 Fixing Permissions..."
find var generated pub/static pub/media app/etc -type f -exec chmod 664 {} \;
find var generated pub/static pub/media app/etc -type d -exec chmod 775 {} \;
chmod +x bin/magento

echo "🏁 Disabling Maintenance Mode..."
php bin/magento maintenance:disable

echo "✅ Deployment Process Finished Successfully."
