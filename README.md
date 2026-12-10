# Costa Living

Laravel 12 marketing and stay discovery site for Costa Living. Public pages include the home page, stay directory, property detail, story and contact pages. Property listing content is currently a small in-controller demo catalogue; connect it to the included `properties` migration and Filament resources before production.

## Local setup

Requires PHP 8.3+ with `pdo_pgsql`, Composer, Node 20+, npm and a running PostgreSQL server.

```sh
composer install
npm install
cp .env.example .env
php artisan key:generate
createdb costaliving
# Edit DB_USERNAME and DB_PASSWORD in .env to match your PostgreSQL role.
php artisan migrate --seed
npm run build
php artisan serve
```

PostgreSQL is the default database (`pgsql`, port `5432`). Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env` for your server. SQLite remains available for local fallback by setting `DB_CONNECTION=sqlite` and `DB_DATABASE=database/database.sqlite`. Keep `APP_DEBUG=false` in production. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` before creating the first admin account. Vite development assets are served with `npm run dev`.

## Deploy with Coolify

Create an application from this repository and choose **Dockerfile** as the build pack. Coolify detects the root `Dockerfile`; set the exposed container port to `8080`. Provide `APP_KEY`, `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, and the PostgreSQL connection variables as environment variables. `DB_HOST` must be the PostgreSQL service hostname reachable from the application container, not `127.0.0.1`. Run `php artisan migrate --force` after the first deployment and after schema changes. Do not add `.env` to Git; it is excluded by `.gitignore` and `.dockerignore`.

## Current scope

The marketing pages are ready for review and responsive across mobile and desktop. The property schema, enquiry persistence and Airbnb click records are present. Admin CRUD, enquiry email, real listing-specific Airbnb URLs, image processing, SEO schema/sitemap and automated tests remain to be connected before production. Demo photography is loaded from Unsplash URLs and needs approved owned/licensed property images for launch.
