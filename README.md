# Website Starter

Laravel Starter Kit with add-ons (seo schema autoload, settings, users, roles, i18n, lang, filters, dynamic columns).

## Start

The login credentials `admin@example.com` and the password `password` can be changed in `AdminSeeder.php` or via the `.env` file.

```sh
npm install --ignore-scripts
composer update

php artisan storage:link
php artisan migrate:fresh --seed

npm run build
php artisan serve
```

## Included

Laravel 13 StarterKit (vue, inertia, ts, tailwind).

- Database configuration.
- SEO schema managed via URL in the database (with Blade autoloading).
- Dynamic table columns defined in a TypeScript file, rendered using an `h()` function (without standard HTML `<table>` tags).
- User profile fields added: avatar, website, and bio.
- User roles and permissions (implemented via Spatie Permissions).
- Visitor tracking logs, including UTM parameters, captured from the website and sent via email.
- Image manipulation utilities for local storage, FTP, or S3 (upload, download, and resizing).
- Contact form with lead storage in the database, including UTM parameter tracking (for handling form inquiries).
- Lead and deal management in the database (incorporating the BANT framework, sales representative assignment, and a full change history for both leads and deals).
- Website visitor analytics, including GeoIP data and UTM parameters from advertisements and emails (featuring charts and a 7- to 30-day historical view).

## MariaDb (11.8.9)

mysql -u root

```sql
-- Create

CREATE USER 'laravel'@'localhost' IDENTIFIED BY 'password';
CREATE USER 'laravel'@'127.0.0.1' IDENTIFIED BY 'password';

CREATE DATABASE laravel_starter CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON laravel_starter.* TO 'laravel'@'localhost';
GRANT ALL PRIVILEGES ON laravel_starter.* TO 'laravel'@'127.0.0.1';

FLUSH PRIVILEGES;
EXIT;

-- Update db,table if exists

ALTER DATABASE laravel_starter CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE visit_logs CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Update user pass

ALTER USER 'laravel'@'localhost' IDENTIFIED BY 'password123';
ALTER USER 'laravel'@'127.0.0.1' IDENTIFIED BY 'password123';
FLUSH PRIVILEGES;
```

## Backup / Restore

Create the laravel_starter tables before the restore.

```sh
cd C:/Program Files/MariaDB 11.8/bin
# Backup
mysqldump -u laravel -ppassword laravel_starter > D:/laravel_starter.sql
mysqldump -u laravel -ppassword laravel_starter utm_logs visit_logs > D:/laravel_starter_stats_log.sql

# Restore
mysql -u laravel -ppassword laravel_starter < D:/laravel_starter.sql
mysql -u laravel -ppassword laravel_starter < D:/laravel_starter_stats_log.sql
```

## Email UTM link

```php
@php
  $utmLink = '?utm_source=newsletter&utm_medium=email&utm_campaign=' . urlencode($newsletter->utm_campaign ?? 'button_link');
@endphp

<a href="{{ $newsletter->link_url . $utmLink }}" class="email-button" target="_blank"
    style="background:#000;color:#fff;font-size:16px;font-weight:650;padding: 13px 35px;text-decoration:none;border-radius:6px;">
    {{ $newsletter->link_text ?? 'See more' }}
</a>

@if($newsletter && $user)
<img class="trimg" src="{{ route('track.newsletter.open', [$newsletter->id, $user->id]) }}?r={{ time() }}" width="1" height="1" style="display:none !important;" alt="" />
@endif
```

## Panel

<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/website-starter.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/leads.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/lead-history.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/analytics.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/utm-reports.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/seo-form.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/homepage.png" width="100%" />
