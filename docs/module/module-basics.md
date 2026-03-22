# Magento 2 Module Development: The Architect's Guide

A production-focused guide for creating robust, maintainable Magento 2 modules.

## 💡 When to Use This
- When implementing custom business logic that doesn't fit into existing modules.
- When integrating with 3rd party services via APIs.
- When overriding or extending core Magento functionality via Plugins or Observers.

---

## 🏗️ 1. Directory Structure
Correct path: `app/code/<Vendor>/<ModuleName>`
Example: `app/code/DevKnowledge/CoreExtension`

## 2. Component Declaration (`module.xml`)
File: `etc/module.xml`
> [!IMPORTANT]
> The `<sequence>` tag is critical. It ensures your module loads AFTER the modules you depend on, allowing your `di.xml` and layout overrides to work correctly.

```xml
<?xml version="1.0"?>
<config xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:noNamespaceSchemaLocation="urn:magento:framework:Module/etc/module.xsd">
    <module name="DevKnowledge_CoreExtension">
        <sequence>
            <module name="Magento_Catalog"/>
            <module name="Magento_Sales"/>
        </sequence>
    </module>
</config>
```

## 3. Registration (`registration.php`)
File: `registration.php`
```php
<?php
use \Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'DevKnowledge_CoreExtension',
    __DIR__
);
```

---

## 🔧 Core Architectural Patterns

### Plugins (Interceptors)
**architectural preferred** over Observers for modifying public method results or arguments.
- **Before**: Modify arguments before the original method runs.
- **After**: Modify the result of the original method.
- **Around**: Wrap the original method (use sparingly as it impacts performance).

File: `etc/di.xml`
```xml
<config xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:noNamespaceSchemaLocation="urn:magento:framework:ObjectManager/etc/config.xsd">
    <type name="Magento\Catalog\Model\Product">
        <plugin name="dev_knowledge_product_price_modifier" 
                type="DevKnowledge\CoreExtension\Plugin\ProductPlugin" 
                sortOrder="10"/>
    </type>
</config>
```

### Dependency Injection (`di.xml`)
Avoid using `ObjectManager` directly in your classes. Inject dependencies via the constructor.
- **Preference**: Use for global overrides of an interface implementation.
- **Virtual Type**: Excellent for configuring generic classes (like Loggers or Search collections) without creating new PHP files.

---

## ⚠️ Common Mistakes
1. **Case-Sensitivity**: Linux filesystems are case-sensitive. `Model/MyModel.php` is different from `model/mymodel.php`. Always use PSR-4 compliant PascalCase for directories and files.
2. **Missing Sequence**: If you try to plugin to a class in `Magento_Catalog` but don't list it in `<sequence>`, your plugin might randomly fail depending on load order.
3. **Using ObjectManager**: Directly calling `ObjectManager::getInstance()` makes code untestable and hides dependencies.

## 🔍 Debugging Tips
- **Check Module Status**: `bin/magento module:status DevKnowledge_CoreExtension`
- **Verify Registration**: Check the `setup_module` table in DB:
  ```sql
  SELECT * FROM setup_module WHERE module = 'DevKnowledge_CoreExtension';
  ```
- **Clear Generated Code**: If changes to `di.xml` or constructors aren't reflecting, run:
  `rm -rf generated/code/DevKnowledge`
- **Helper Debug**:
  ```php
  // use my custom debug function here
  ```
