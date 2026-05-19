# PrimeWear

PrimeWear is a premium PHP 8.2+ MVC eCommerce clothing platform with MySQL, Composer autoloading, secure REST-style routing, TailwindCSS, Alpine.js, PHPMailer, Paystack, Vessel/Pave virtual-account integration, admin analytics, PWA assets, SEO files, and production-minded security middleware.

## Sections

1. **Folder structure**: `app/`, `public/`, `storage/`, `config/`, `routes/`, and `database/` separate MVC source, web assets, writable files, configuration, routes, and schema.
2. **Database schema**: `database/schema.sql` defines users, admins, roles, categories, products, product images, variations, carts, wishlists, orders, payments, coupons, reviews, settings, banners, notifications, audit logs, login attempts, password resets, and virtual accounts.
3. **Composer packages**: `composer.json` requires PHP 8.2+, PHPMailer, Firebase JWT, PSR-4 autoloading, and optimized autoload output.
4. **Environment variables**: `.env.example` includes app, session, database, SMTP, Paystack, Vessel/Pave, JWT, reCAPTCHA, analytics, and Cloudflare settings.
5. **Core framework setup**: `app/Core` contains routing, request/response, views, PDO database access, sessions, CSRF, validation, JWT, rate limiting, upload handling, and security headers.
6. **Authentication system**: `AuthController` provides login, register, password-reset pages, session regeneration, role-aware redirects, CSRF, and rate limiting.
7. **Admin dashboard**: `/admin` includes responsive sidebar navigation, analytics cards, revenue panel, best-seller panel, and resource management stubs.
8. **Frontend pages**: Home, shop, product detail, category, cart, checkout, wishlist, dashboard, login/register, forgot password, order tracking, contact, FAQ, about, privacy, terms, and offline pages are included.
9. **Payment integrations**: Paystack and Vessel/Pave services implement API requests, verification helpers, webhook signature validation, virtual accounts, bank retrieval, retries, and JSON responses.
10. **Security middleware**: CSRF, auth, admin auth, API token validation, rate limiting, secure headers, protected `.env`, disabled directory listing, file MIME checks, and upload sanitization are included.
11. **API routes**: `/api/auth/login`, `/api/products`, `/api/orders`, `/api/payments`, `/api/cart`, and `/api/user` return JSON with middleware.
12. **Models**: Base model plus product and domain models provide PDO-ready query structure.
13. **Controllers**: Frontend, auth, cart, payment, admin, and API controllers organize MVC responsibilities.
14. **Views**: Reusable app/admin layouts, product cards, frontend pages, auth forms, admin pages, and legal/support pages are included.
15. **JavaScript features**: `public/assets/js/app.js` adds service-worker registration and lazy background support; Alpine powers menus and dark mode toggles.
16. **Deployment guide**: `INSTALL.md` documents PHP extensions, Composer, `.env`, schema import, Apache document root, writable directories, HTTPS, webhooks, and production hardening.

## Quick start

```bash
composer install
cp .env.example .env
mysql < database/schema.sql
php -S 127.0.0.1:8080 -t public
```
