# PrimeWear test deployment

This repository now includes a Docker-based test deployment so reviewers can run the storefront, admin UI, API routes, and health check without configuring Apache/PHP/MySQL manually.

## One-command local deployment

```bash
make deploy-test
```

Then open:

- Storefront: <http://localhost:8080>
- Shop: <http://localhost:8080/shop>
- Admin login: <http://localhost:8080/admin/login>
- Health check: <http://localhost:8080/health>

## Test login

The current scaffold uses a development auth adapter so the UI can be tested before a real user repository is connected:

- Customer: `customer@primewear.test` with any password of at least 8 characters.
- Admin: `admin@primewear.test` with any password of at least 8 characters. Any email containing `admin` is routed to the admin dashboard.

## Services included

`docker-compose.yml` starts:

1. `app`: PHP 8.2 Apache container with `pdo_mysql`, `gd`, `mbstring`, `zip`, `rewrite`, `headers`, and `expires` enabled.
2. `db`: MariaDB 11.4 with `database/schema.sql` imported on first boot.

The application reads `.env.docker`, which sets `SESSION_SECURE=false` for HTTP localhost testing and points the app at the MariaDB service.

## Useful commands

```bash
make health      # curl the app health endpoint
make logs        # stream app logs
make down        # stop containers
make lint        # PHP syntax checks
make validate    # composer.json validation
```

## Notes for production

- Replace every secret in `.env.docker` or use `.env.example` as the production template.
- Set `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE=true`, and an HTTPS `APP_URL`.
- Run `composer install --no-dev --optimize-autoloader` when network access to Packagist is available.
- Terminate TLS at your load balancer/CDN and keep Apache document root pointed at `public/` only.
