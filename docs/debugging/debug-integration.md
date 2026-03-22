# Integrating Expert Debug Helpers

Accelerate your local development by making powerful debug tools available globally.

## 💡 When to Use This
- During initial development of complex logic.
- When troubleshooting issues that are hard to trace via standard logs.
- When you need a quick "dump and die" mechanism in non-production environments.

---

## 🏗️ Method 1: Global Bootstrap (Standard)
1. Add to `app/bootstrap.php` right after `<?php`:
```php
require_once __DIR__ . '/../snippets/php-helpers.php';
```

## 🏗️ Method 2: Composer Autoload (Cleaner)
Add to the root `composer.json`:
```json
"autoload": {
    "files": ["snippets/php-helpers.php"]
}
```
Then run: `composer dump-autoload`

---

## 🛠️ Expert Logging: PSR-3 & Beyond
While custom helpers are great for `pr()`, use PSR-3 standards for clean, production-ready logging.

### Basic PSR-3 Usage (via Injecton)
```php
public function __construct(\Psr\Log\LoggerInterface $logger) {
    $this->logger = $logger;
}

$this->logger->info('Debug message', ['data' => $myObject]);
```

### Custom Log File Integration
If you need a separate file for a specific module:
File: `etc/di.xml`
```xml
<virtualType name="DevKnowledgeCoreExtensionLogger" type="Magento\Framework\Logger\Monolog">
    <arguments>
        <argument name="name" xsi:type="string">CustomSync</argument>
        <argument name="handlers" xsi:type="array">
            <item name="debug" xsi:type="object">DevKnowledgeCoreExtensionHandler</item>
        </argument>
    </arguments>
</virtualType>

<virtualType name="DevKnowledgeCoreExtensionHandler" type="Magento\Framework\Logger\Handler\Base">
    <arguments>
        <argument name="fileName" xsi:type="string">/var/log/custom_sync.log</argument>
    </arguments>
</virtualType>
```

---

## ⚠️ Common Mistakes
1. **Pushing to Production**: Never commit `app/bootstrap.php` changes or `php-helpers.php` calls to a production branch.
2. **Insecure Dumps**: Dumping sensitive user data (passwords, PII) into logs.
3. **Formatting**: Using `print_r` without `<pre>` tags in browser outputs.

## 🔍 Debug Tips
- Use `invilog($data, 'debug.log')` from our helpers for quick file-based tracing.
- Use `t()` for a readable backtrace to find who is calling your function.
- **Quick Check**:
  ```php
  // use my custom debug function here for rapid inspection
  ```
