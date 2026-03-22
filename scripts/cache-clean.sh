#!/bin/bash

# Simple Cache Clean & Flush Script

echo "🧹 Cleaning Magento Cache..."
php bin/magento cache:clean

echo "🔥 Flushing Magento Cache..."
php bin/magento cache:flush

echo "✅ Cache operations completed."
