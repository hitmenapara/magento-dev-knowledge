# Magento 2 Module Boilerplate (Base)

A clean, production-ready starting point for any new Magento 2 module.

## 🚀 How to Use

1. **Copy** this directory to `app/code/<YourVendor>/<YourModule>`.
2. **Rename** the following:
   - In `registration.php`: Change `Boilerplate_Base` to `YourVendor_YourModule`.
   - In `etc/module.xml`: Change `Boilerplate_Base` to `YourVendor_YourModule`.
3. **Customize**:
   - Add your logic in `Model/`, `Controller/`, `Plugin/`, or `Observer/`.
   - Update `etc/di.xml` for dependencies.
4. **Deploy**:
   ```bash
   php bin/magento setup:upgrade
   ```

---

## 🏗️ Included Structure
- `registration.php`: Standard registration logic.
- `etc/module.xml`: Basic dependency declaration.

> [!TIP]
> Always use a clear Vendor and Module name to avoid conflicts and maintain PSR-4 compatibility.
