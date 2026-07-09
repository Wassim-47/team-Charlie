# Randot Travel Production Hosting Checklist

Use this when deploying to the cPanel hosting environment.

---

## 1. Do not upload these folders/files

Never upload or deliver:

```txt
.env
vendor/
node_modules/
public/build/ from an old machine unless you intentionally built it
storage/framework/cache/*
storage/framework/views/*
storage/logs/*
```

The final source ZIP excludes these.

---

## 2. Recommended cPanel structure

Recommended structure:

```txt
/home/USERNAME/randot-app        Laravel application files
/home/USERNAME/public_html       public website files only
```

Put the Laravel project outside `public_html`.

Then copy the contents of the Laravel `public/` folder into `public_html`.

---

## 3. public_html/index.php correction

Inside `public_html/index.php`, paths should point to the Laravel app folder.

Example:

```php
require __DIR__.'/../randot-app/vendor/autoload.php';
$app = require_once __DIR__.'/../randot-app/bootstrap/app.php';
```

Do not use `DIR`. Use `__DIR__`.

---

## 4. Production `.env`

Create `.env` on the server manually. Do not upload your local `.env`.

Base settings:

```env
APP_NAME="Randot Travel"
APP_ENV=production
APP_KEY=base64:GENERATE_A_REAL_KEY
APP_DEBUG=false
APP_URL=https://your-real-domain.com
FORCE_HTTPS=true

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=cpanel_database_name
DB_USERNAME=cpanel_database_user
DB_PASSWORD=real_password

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax

MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@your-real-domain.com
MAIL_FROM_NAME="Randot Travel"
ADMIN_NOTIFY_EMAIL=info@your-real-domain.com
```

Generate the key on the server:

```bash
php artisan key:generate --force
```

---

## 5. Install dependencies

On server, if SSH is available:

```bash
cd /home/USERNAME/randot-app
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

If Node is available on server:

```bash
npm install
npm run build
```

If Node is not available on server:

- Build locally with `npm install && npm run build`.
- Upload the generated `public/build` folder to the server.

---

## 6. Folder permissions

Make sure these are writable by the web server:

```txt
storage/
bootstrap/cache/
public/images/packages/
```

Recommended starting permissions:

```bash
chmod -R 775 storage bootstrap/cache public/images/packages
```

---

## 7. SSL / HTTPS

Before going live:

- Enable SSL certificate in cPanel.
- Confirm the site opens with `https://`.
- Set `FORCE_HTTPS=true`.
- Set `SESSION_SECURE_COOKIE=true`.

---

## 8. Final production checks

Check:

- Homepage opens.
- Login/register works.
- Admin dashboard opens.
- Activity logs page opens.
- Contact form saves and emails.
- Tour request saves and emails.
- Package image upload works.
- CSV exports download.
- Arabic RTL still works.
- Vietnamese switch works.
- `APP_DEBUG=false`.
- `.env` is not accessible from browser.
- `/vendor`, `/storage/logs`, and Laravel source files are not publicly visible.

---

## 9. Security scan commands before delivery

Run locally or on a safe machine:

```bash
composer audit
npm audit
php artisan test
npm run build
```

Fix serious production dependency vulnerabilities before final delivery.
