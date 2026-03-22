# Magento 2 Theme Development: Visual Excellence

Guide to creating high-performance, maintainable custom themes in Magento 2.

## 💡 When to Use This
- When building a unique storefront identity.
- When optimizing LCP/CLS for Core Web Vitals.
- When customizing layouts for specific category or product types.

---

## 🏗️ 1. Theme Setup
Directory: `app/design/frontend/<Vendor>/<theme_name>`

### Declare Theme (`theme.xml`)
```xml
<theme xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:noNamespaceSchemaLocation="urn:magento:framework:Config/etc/theme.xsd">
     <title>Expert Dev Theme</title>
     <parent>Magento/blank</parent> <!-- Blank is preferred for performance over Luma -->
     <media>
         <preview_image>media/preview.jpg</preview_image>
     </media>
</theme>
```

### Register Theme (`registration.php`)
```php
<?php
use \Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::THEME,
    'frontend/DevKnowledge/expert_theme',
    __DIR__
);
```

---

## 🎨 Best Practices: Layout & Styles

### Layout XML Optimization
- **Use `referenceBlock` or `referenceContainer`**: Never recreate blocks if you just need to move or remove them.
- **Removing Blocks**: Use `<referenceBlock name="block.name" remove="true"/>`.
- **Moving Blocks**: Use `<move element="source.name" destination="destination.name" after="-"/>`.

### Modern Styling (LESS/CSS)
- **Avoid Global Styles**: Use `_extend.less` within specific module folders inside your theme (e.g., `Magento_Catalog/web/css/source/_extend.less`).
- **Critical CSS**: Implement critical CSS for above-the-fold content to improve page load speed.

---

## ⚠️ Common Mistakes
1. **Editing Vendor Files**: Never edit files in `vendor/magento`. Always override in your theme or module.
2. **Hardcoding URLs**: Use `{{view url='images/logo.svg'}}` in templates/CMS blocks instead of hardcoded paths.
3. **Too Many Plugins**: Avoid using heavy JavaScript plugins when simple CSS or native JS will suffice.

## 🔍 Debugging Tips
- **Template Path Hints**: 
  `bin/magento dev:tests:run` (or enable via Admin: Stores > Configuration > Advanced > Developer).
- **Clean Static Files**:
  `rm -rf pub/static/frontend/DevKnowledge/expert_theme`
- **Check Layout XML Logs**: Look for "Broken reference" in `var/log/system.log` when elements don't appear.
- **Quick CSS Inspection**:
  ```php
  // use my custom debug function here to dump layout data if needed
  ```

---

## 🚀 Deployment
1. `bin/magento setup:upgrade`
2. `bin/magento setup:static-content:deploy -f` (Use `-f` in developer mode).
3. `bin/magento cache:flush`
