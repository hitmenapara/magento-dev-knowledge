# Magento 2 Developer Utility Commands

A comprehensive list of essential CLI commands for Magento 2 development.

## ✅ Setup & Deployment

| Command | Description |
|---------|-------------|
| `php bin/magento setup:upgrade` | Upgrade database schema and data |
| `php bin/magento setup:upgrade --keep-generated` | Upgrade without deleting generated files |
| `php bin/magento setup:di:compile` | Compile Dependency Injection |
| `php bin/magento setup:static-content:deploy -f` | Deploy static assets (forced) |
| `php bin/magento setup:static-content:deploy -f en_GB` | Deploy for specific locale |
| `php bin/magento indexer:reindex` | Reindex all indexers |
| `php bin/magento cache:clean` | Clean enabled cache types |
| `php bin/magento cache:flush` | Flush all cache storage |

## ⚙️ Deployment Modes

- **Show mode**: `php bin/magento deploy:mode:show`
- **Set Developer**: `php bin/magento deploy:mode:set developer`
- **Set Production**: `php bin/magento deploy:mode:set production`
- **Set Production (Skip Compile)**: `php bin/magento deploy:mode:set production --skip-compilation`

## 🧩 Maintenance Mode

- **Enable (with IP whitelist)**: `php bin/magento maintenance:enable --ip={IP} --ip={IP}`
- **Enable**: `php bin/magento maintenance:enable`
- **Disable**: `php bin/magento maintenance:disable`
- **Status**: `php bin/magento maintenance:status`

## 👤 Admin User Management

- **Create Admin**:
  ```bash
  php bin/magento admin:user:create --admin-user=jasmin --admin-password=jasmin4321 --admin-email=jasminv.dev@gmail.com --admin-firstname=jasmin --admin-lastname=vaghela
  ```

## 🚀 Combined Deployment Command

```bash
php bin/magento maintenance:enable && php bin/magento setup:upgrade && php bin/magento setup:di:compile && php bin/magento setup:static-content:deploy -f && php bin/magento maintenance:disable
```

## 🌐 System Configuration

- **Show Base URL**: `php bin/magento config:show web/secure/base_url`
- **Show Admin URI**: `php bin/magento info:adminuri`
- **Set URLs (Local Setup)**:
  ```bash
  php bin/magento config:set web/secure/base_url 'http://dev.site_url.local/'
  php bin/magento config:set web/unsecure/base_url 'http://dev.site_url.local/'
  ```

## 🗄️ Database & File Backups

- **Dump Database (Compressed)**:
  ```bash
  mysqldump --opt --skip-lock-tables --routines --max_allowed_packet=2G -u <user> -p <db> | gzip > backup-$(date +%F).sql.gz
  ```
- **Restore Database**:
  ```bash
  gunzip < <file>.sql.gz | mysql -u <user> -p <db>
  ```
- **Tar Files (Exclude Pub)**:
  ```bash
  tar --exclude='public_html/pub' -czf backup-$(date +%F).tar.gz public_html/
  ```

## 🛡️ File Permissions

```bash
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod -R 777 var generated pub/static pub/media app/etc
chmod +x bin/magento
```

## 🔽 Upgrade Process (Composer)

```bash
php bin/magento maintenance:enable
composer require magento/product-community-edition 2.4.X --no-update
composer update
php bin/magento setup:upgrade
php bin/magento maintenance:disable
```
