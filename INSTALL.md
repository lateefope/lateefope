# PrimeWear installation guide

1. Install PHP 8.2+, MySQL/MariaDB, Apache with `mod_rewrite`, Composer, and required PHP extensions: PDO MySQL, OpenSSL, cURL, mbstring, fileinfo, GD, JSON, and intl.
2. Run `composer install --no-dev --optimize-autoloader`.
3. Copy `.env.example` to `.env`, set strong secrets, database credentials, SMTP credentials, Paystack keys, Vessel/Pave keys, Google Analytics, Facebook Pixel, and Cloudflare trusted proxies.
4. Import `database/schema.sql` into MySQL/MariaDB.
5. Point Apache document root to `public/` and keep the project root outside public web access.
6. Ensure `storage/`, `storage/logs/`, `storage/cache/`, `storage/sessions/`, and `public/uploads/` are writable by the web server.
7. Configure Paystack webhook URL as `/webhooks/paystack` and Vessel/Pave webhook URL as `/webhooks/vessel` over HTTPS.
8. Place uploads behind MIME validation, image re-encoding, random filenames, and Cloudflare WAF/rate-limit rules.
9. Enable HTTPS, HSTS, secure cookies, database backups, queue workers for email, and CDN caching for assets.
10. Review admin settings at `/admin/settings` before launch.
