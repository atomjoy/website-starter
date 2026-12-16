# Website Starter

Website Starter - Laravel Starter Kit z dodatkami (seo schema autoload, settings, users, roles, i18n, lang, filters, dynamic columns).

## Start

Dane logowania `admin@example.com` hasło `password` można zmienić w `AdminSeeder.php` lub z `.env`.

```sh
npm install --ignore-scripts
composer update

php artisan storage:link
php artisan migrate:fresh --seed

npm run build
php artisan serve
```

## Zawiera

Laravel 13 StarterKit (vue, inertia, ts, tailwind).

- Ustawienia w bazie danych.
- Seo schema po url w bazie danych (blade autoload).
- Dynamiczne kolumny tabel z pliku ts z h() bez tabelek.
- W profilu usera dodane pola: avatar, website, bio.
- Role i uprawnienia dla userów (Spatie permissions).
- Logi śledzenia odwiedzin z UTM na stronie w email.
- Manipulatory obrazków z local ftp lub s3 (upload, download, zmiana rozmiaru).
- Formularz kontaktowy z leadami w db i UTM (minimum do obsługi zapytań z formularza).
- Kontakt leady i deale w db (BANT z podziałem na handlowców i historią zmian leada i deala).
- Analityka odwiedzin strony z GeoIp i UTM z reklam i email (wykresy, historia 7 do 30 dni).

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

Utwórz tabele laravel_starter przed restore (demo data public/default/mysql).

```sh
cd C:/Program Files/MariaDB 11.8/bin
# Backup
mysqldump -u laravel -ppassword laravel_starter > D:/laravel_starter.sql
mysqldump -u laravel -ppassword laravel_starter utm_logs visit_logs > D:/laravel_starter_stats_log.sql

# Restore
mysql -u laravel -ppassword laravel_starter < D:/laravel_starter.sql
mysql -u laravel -ppassword laravel_starter < D:/laravel_starter_stats_log.sql
```

## Panel

<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/website-starter.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/leads.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/lead-history.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/analytics.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/utm-reports.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/seo-form.png" width="100%" />
<img src="https://raw.githubusercontent.com/atomjoy/website-starter/refs/heads/main/screenshots/homepage.png" width="100%" />
