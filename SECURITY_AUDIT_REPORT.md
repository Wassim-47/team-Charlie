# Randot Travel Security & Quality Audit Report

This report is based on the latest uploaded project: `project(1).rar`.

The goal of this pass was not only to patch visible bugs, but also to check whether the professor's remarks were actually present in the latest code and then fix them without overwriting the latest project state.

---

## 1. Important sandbox limitation

The uploaded project contained `vendor/` and `node_modules/`. Those folders are machine-specific and should not be trusted for verification.

In this sandbox:

- `npm run build` could not be fully verified because the uploaded `node_modules` had executable/native dependency issues.
- `php artisan test` could not be fully executed because the sandbox PHP installation is missing `DOMDocument` and database PDO drivers.
- PHP syntax checks were executed on the changed PHP files and passed.
- `php artisan route:list` was executed successfully and confirmed the route table loads.

This is not a project failure by itself. It means the final verification must be done on the real development machine after running fresh installs:

```bash
composer install
npm install
php artisan test
npm run build
```

---

## 2. Professor remarks: checked one by one

### 2.1 Duplicate email bug in `TourRequestController::store()`

**Status: Confirmed real. Fixed.**

The old code sent the admin notification twice:

1. Once without error handling.
2. Again inside a `try/catch`.

Why it mattered:

- The admin could receive duplicate emails.
- The first unguarded send could throw a server error after the request was saved.
- The user could see a broken page even though the database record was already created.

Fix:

- Removed the duplicate unguarded mail send.
- Kept exactly one admin email send.
- Wrapped it safely in `try/catch` and logs failures.
- Added a feature test that asserts one admin email is sent.

Changed file:

- `app/Http/Controllers/TourRequestController.php`

---

### 2.2 Dead / unreachable leftover code in `TourRequestController`

**Status: Confirmed real. Fixed.**

The old file had unreachable code after a `return redirect()->route('login')`. That leftover code referenced `$tourRequest` before it existed.

Why it mattered:

- It did not run, but it showed copy-paste risk.
- If someone later moved the code, it could become a real crash.

Fix:

- Removed the unreachable block.
- Cleaned the method order.

Changed file:

- `app/Http/Controllers/TourRequestController.php`

---

### 2.3 Duplicated validation rules in `TourRequestController::store()`

**Status: Confirmed real. Fixed.**

The old validation array repeated fields like `phone`, `preferred_dates`, and `budget_range`.

Why it mattered:

- PHP keeps the last duplicate key, so it was not crashing.
- But it was messy and unsafe for future maintenance.

Fix:

- Removed duplicate validation entries.
- Kept one clean rule per field.
- Kept support for combined phone fields, preferred date, currency, budget min, and budget max.

Changed file:

- `app/Http/Controllers/TourRequestController.php`

---

### 2.4 Package image upload had no real validation

**Status: Confirmed real. Fixed.**

The old validation only used:

```php
'image' => ['nullable']
```

Why it mattered:

- It allowed unsafe uploads from an admin session.
- It trusted client-supplied extensions.
- It saved files directly into the public folder.

Fix:

- Added Laravel image validation.
- Allowed only JPG, JPEG, PNG, and WEBP.
- Added MIME type validation.
- Added max file size of 2MB.
- Replaced original filenames with UUID filenames.
- Added tests for non-image files and oversized image files.

Changed file:

- `app/Http/Controllers/Admin/PackageAdminController.php`

---

### 2.5 Public form rate limiting

**Status: Confirmed missing. Fixed.**

Login had rate limiting, but contact form and tour request submission did not.

Why it mattered:

- Bots could spam the contact form.
- Logged-in clients could flood the request system.
- The admin inbox/database could be abused.

Fix:

- Contact form: `throttle:5,1`
- Tour request form: `throttle:3,1`
- Added contact rate limit test.

Changed file:

- `routes/web.php`

---

### 2.6 `.env` included in delivered project

**Status: Confirmed in upload. Fixed in final delivery.**

The uploaded archive included `.env`.

Why it mattered:

- `.env` must never be committed, shared, zipped, or delivered publicly.
- It can contain real database credentials, SMTP credentials, app keys, and secret values.

Fix:

- The final clean ZIP excludes `.env`.
- `.env.example` was improved.
- `.env.production.example` was added.
- `.gitignore` already had `.env`, but delivery packaging must also exclude it.

Changed/added files:

- `.env.example`
- `.env.production.example`

---

### 2.7 Production session/cookie settings

**Status: Needed for production. Improved with examples.**

The uploaded `.env` was still local/dev style:

- `APP_ENV=local`
- `APP_DEBUG=true`
- `SESSION_ENCRYPT=false`
- No production secure cookie settings enabled.

Fix:

- Added clear production `.env` template.
- Added `FORCE_HTTPS=true` support in production.
- Production template sets:
  - `APP_ENV=production`
  - `APP_DEBUG=false`
  - `SESSION_ENCRYPT=true`
  - `SESSION_SECURE_COOKIE=true`
  - `SESSION_SAME_SITE=lax`

Changed/added files:

- `.env.production.example`
- `app/Providers/AppServiceProvider.php`

---

### 2.8 Basic admin action logging

**Status: Missing. Added.**

The project had no audit trail for admin decisions.

Why it mattered:

- The admin panel handles requests, messages, packages, services, reviews, and client notes.
- For an international company, the business should know who changed what and when.

Fix:

- Added `admin_action_logs` table.
- Added `AdminActionLogger` support class.
- Added Activity Logs admin page.
- Added logging to request, package, service, review, contact message, client, and export actions.

Added/changed files:

- `database/migrations/2026_06_21_000001_create_admin_action_logs_table.php`
- `app/Models/AdminActionLog.php`
- `app/Support/AdminActionLogger.php`
- `app/Http/Controllers/Admin/AdminActionLogController.php`
- `resources/views/admin/activity-logs/index.blade.php`
- `routes/web.php`
- Admin navigation files

---

### 2.9 Tests for fixes

**Status: Added, but not executable in this sandbox.**

Added tests for:

- Tour request sends exactly one admin email.
- Tour request honeypot blocks bots.
- Client cannot create more than two active requests.
- Contact form sends exactly one admin email.
- Contact form honeypot blocks bots.
- Contact form rate limit.
- Package image upload rejects invalid files.
- Package image upload rejects files above 2MB.
- Admin client profile changes are logged.
- Registration/password tests updated for strong password policy.

Added/changed files:

- `tests/Feature/Security/TourRequestSecurityTest.php`
- `tests/Feature/Security/ContactFormSecurityTest.php`
- `tests/Feature/Security/PackageUploadValidationTest.php`
- `tests/Feature/Security/AdminActionLogTest.php`
- `tests/Feature/Auth/RegistrationTest.php`
- `tests/Feature/Auth/PasswordUpdateTest.php`
- `tests/Feature/Auth/PasswordResetTest.php`

Must be run locally with:

```bash
php artisan test
```

---

## 3. Additional security enhancements added

### 3.1 Honeypot anti-spam fields

**Status: Added.**

Forms now include an invisible `website_url` field. Normal users do not see it. Many bots fill it, so the controller silently blocks the request.

Changed files:

- `resources/views/home.blade.php`
- `public/css/randot-public.css`
- `app/Http/Controllers/TourRequestController.php`
- `app/Http/Controllers/ContactController.php`

---

### 3.2 Security headers middleware

**Status: Added.**

Added middleware for:

- `X-Frame-Options: SAMEORIGIN`
- `X-Content-Type-Options: nosniff`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy`
- Basic Content Security Policy

Changed files:

- `app/Http/Middleware/SecurityHeaders.php`
- `bootstrap/app.php`

---

### 3.3 Sensitive admin notes encrypted at rest

**Status: Added.**

Fields encrypted:

- `admin_private_badge`
- `admin_private_note`

Why:

- These fields contain internal business judgments about clients.
- If the database is leaked, these values are harder to read.

Changed/added files:

- `app/Models/User.php`
- `database/migrations/2026_06_21_000004_encrypt_existing_client_admin_fields.php`

Important note:

- Because encrypted fields cannot be searched normally, admin client search now searches only name/email.

---

### 3.4 Soft deletes

**Status: Added.**

Soft deletes were added to:

- Services
- Packages
- Reviews
- Contact messages
- Tour requests

Why:

- Safer recovery path.
- Better auditability.
- Avoids permanently destroying business records by accident.

Changed/added files:

- `database/migrations/2026_06_21_000002_add_soft_deletes_to_admin_content_tables.php`
- `database/migrations/2026_06_21_000005_add_soft_deletes_to_tour_requests_table.php`
- `app/Models/Service.php`
- `app/Models/TourPackage.php`
- `app/Models/TourReview.php`
- `app/Models/ContactMessage.php`
- `app/Models/TourRequest.php`

---

### 3.5 Session invalidation on password change

**Status: Added.**

When a password changes:

- Other active sessions for that user are logged out.
- Current session is regenerated.
- The password update now uses the same strong password policy as registration.

Changed files:

- `app/Http/Controllers/Auth/PasswordController.php`
- `resources/views/profile/partials/update-password-form.blade.php`

---

### 3.6 Failed admin login monitoring

**Status: Added.**

Failed login attempts for real admin emails are now logged.

Changed file:

- `app/Http/Requests/Auth/LoginRequest.php`

---

### 3.7 Two-admin conflict protection

**Status: Improved.**

Problem:

- If two admins modify the same request/client/package at the same time, they can overwrite each other's changes.

Fix added:

- Sensitive admin updates now use database transactions.
- Important records are locked with `lockForUpdate()` before modification.
- Admin actions are logged.

Areas covered:

- Requests
- Clients
- Packages
- Services
- Reviews
- Contact messages

Future enterprise improvement:

- Add optimistic locking / stale edit detection, where the system refuses to save if another admin changed the record after the page was opened.

---

## 4. Filipino changed to Vietnamese

**Status: Done.**

Changed public language support from Filipino to Vietnamese:

- `fil` removed from public language switcher.
- `vi` added.
- Vietnamese language file added.
- Vietnamese translation database columns added.
- Existing old `*_fil` database fields are kept only for backward compatibility so older migrations and old data do not break.

Changed/added files:

- `routes/web.php`
- `app/Http/Middleware/SetLocale.php`
- `resources/views/layouts/public.blade.php`
- `lang/vi/site.php`
- `database/migrations/2026_06_21_000003_add_vietnamese_translation_fields.php`
- `database/seeders/RandotCompanyContentSeeder.php`

---

## 5. Hosting readiness check

The uploaded project was not production-ready yet.

Evidence:

- `.env` was included in the upload.
- `.env` was local/dev configuration.
- `APP_DEBUG=true`.
- `DB_HOST=127.0.0.1`.
- `SESSION_ENCRYPT=false`.
- `SESSION_SECURE_COOKIE` was not production-ready.
- `vendor/` and `node_modules/` were included.
- No clear production deployment `.env` was present.

Fix added:

- Final ZIP excludes `.env`, `vendor/`, `node_modules/`, `public/build/`, and caches.
- Added `.env.production.example`.
- Added production hosting checklist.

---

## 6. Items intentionally not fully added yet

### 6.1 Full admin two-factor authentication

Not added yet.

Reason:

- Proper 2FA needs Laravel Fortify or another 2FA flow.
- Adding it quickly without testing could break login and lock out admins.

Recommendation:

- Add admin-only 2FA as a separate controlled upgrade after the current project is installed and tested.

### 6.2 Sentry/error monitoring

Not added yet.

Reason:

- It requires an external account and DSN.

Recommendation:

- Add Sentry free tier or another monitoring provider before production.

### 6.3 Dependency vulnerability audits

Not completed in sandbox.

Reason:

- Composer is not available in this sandbox.
- npm audit requires a clean install and internet/dependency resolution.

Must be run locally:

```bash
composer audit
npm audit
```

---

## 7. Final local verification checklist

After extracting the clean ZIP:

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

Then manually test:

- Homepage loads.
- Language switcher: English, French, Vietnamese, Arabic.
- Registration rejects weak passwords.
- Registration sends user to email verification screen.
- Login works.
- Admin login works.
- Admin dashboard opens.
- Activity logs page opens.
- Contact form works.
- Tour request form works.
- Two active request limit works.
- Package image upload rejects invalid files.
- Admin delete confirmation works.
- Admin can manage services/packages/reviews/messages/clients.
- CSV exports download.
- `APP_DEBUG=false` is used in production only.

---

## 8. Final conclusion

The professor's main functional and security remarks were valid. The biggest real issues were the duplicate tour request email, unsafe package image upload validation, missing public form throttling, and production delivery hygiene around `.env`.

This version fixes those issues and adds a stronger base for an international business system: admin logging, soft deletes, encryption for private client notes, security headers, honeypot protection, rate limiting, and production configuration guidance.
