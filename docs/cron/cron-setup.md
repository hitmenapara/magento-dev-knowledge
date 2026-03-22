# Magento 2 Cron Jobs: Production Management

Reliable scheduling and troubleshooting for high-scale Magento 2 environments.

## 💡 When to Use This
- For asynchronous data processing (Inventory sync, Order exports).
- For periodic system cleanup (Log rotation, Cache clearing).
- For scheduled customer communications (Abandoned cart emails).

---

## 🏗️ 1. Professional Cron Setup
Standard installation:
```bash
bin/magento cron:install
```

### Advanced: Cron Groups
For high-traffic sites, separate your jobs into groups to prevent one slow job from blocking others.
File: `etc/crontab.xml`
```xml
<?xml version="1.0"?>
<config xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:noNamespaceSchemaLocation="urn:magento:module:Magento_Cron:etc/crontab.xsd">
    <group id="custom_integration_group">
        <job name="sync_inventory_job" instance="DevKnowledge\CoreExtension\Cron\Sync" method="execute">
            <schedule>*/5 * * * *</schedule>
        </job>
    </group>
</config>
```
> [!TIP]
> Run a specific group separately in your system crontab:
> `* * * * * /usr/bin/php /var/www/html/bin/magento cron:run --group=custom_integration_group`

---

## 🛡️ 2. Implementing Resilient Cron Logic
Always use try-catch blocks and implement locking to prevent overlapping executions.

File: `Cron/Sync.php`
```php
<?php
namespace DevKnowledge\CoreExtension\Cron;

class Sync
{
    private $logger;

    public function __construct(\Psr\Log\LoggerInterface $logger) {
        $this->logger = $logger;
    }

    public function execute()
    {
        try {
            // Check for external locks if necessary
            // logic goes here...
            
            // use my custom debug function here for progress tracking
        } catch (\Exception $e) {
            $this->logger->critical($e->getMessage());
             // use my custom debug function here for error analysis
        }
    }
}
```

---

## ⚠️ Common Mistakes
1. **Using `exit()` or `die()`**: This will kill the entire Magento cron process, stopping all other scheduled jobs.
2. **Infinite Loops**: Always set a timeout or a maximum number of records to process per run.
3. **Memory Leaks**: In large imports, unset large arrays and trigger `gc_collect_cycles()` if necessary.

## 🔍 Debugging & Monitoring
- **Check Cron Schedule**:
  ```sql
  /* Find jobs that are stuck or failed */
  SELECT job_code, status, messages, created_at, finished_at 
  FROM cron_schedule 
  WHERE status IN ('error', 'missed') 
  ORDER BY created_at DESC LIMIT 20;
  ```
- **Force Run a Job**: Use `n98-magerun2 sys:cron:run <job_code>` for instant testing.
- **Log Verification**:
  `tail -f var/log/cron.log`
