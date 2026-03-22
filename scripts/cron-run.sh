#!/bin/bash

# Manually Run Magento Cron Jobs

echo "⏰ Running Magento Crons..."
php bin/magento cron:run

echo "📝 Checking var/log/cron.log for errors..."
tail -n 20 var/log/cron.log

echo "✅ Cron run completed."
