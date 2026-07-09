# Post-Fix Testing Steps

Run these after extracting the clean ZIP.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan optimize:clear
npm run build
php artisan test
```

If MySQL is not running, fix `.env` first:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=b2b_tourism
DB_USERNAME=root
DB_PASSWORD=
```

Then create the database manually and run:

```bash
php artisan migrate --seed
```

Manual test order:

1. Homepage.
2. Language switcher.
3. Register weak password rejection.
4. Register strong password.
5. Login as admin.
6. Admin dashboard.
7. Activity logs.
8. Contact form.
9. Tour request form.
10. 2 active request limit.
11. Package image upload validation.
12. Package/service/review/message delete confirmation.
13. CSV exports.
14. Mobile responsive check.
