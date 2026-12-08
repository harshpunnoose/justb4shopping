# JustB4Shopping

JustB4Shopping ([www.justb4shopping.com](https://www.justb4shopping.com)) is an Indian price comparison, coupons and deals site. Shoppers search for a product, compare its price across online stores, and find the coupons, deals and bank offers that apply, then reach the store through affiliate redirects that earn the site a commission. It is a Laravel 12 rewrite of the original CodeIgniter site; see [docs/SPEC.md](docs/SPEC.md) for the full specification and [docs/TASKS.md](docs/TASKS.md) for the build plan.

## Local setup

You need PHP 8.3, Composer, Node 22 or newer and Docker Desktop (with WSL 2 on Windows). MySQL 8.4, Redis, Meilisearch and Mailpit run in Docker through Laravel Sail.

```bash
composer install
cp .env.example .env
php artisan key:generate
./vendor/bin/sail up -d            # starts the app, MySQL, Redis, Meilisearch and Mailpit
./vendor/bin/sail artisan migrate
npm install
npm run dev                        # Vite dev server for CSS and JS
```

| Service | Address |
| --- | --- |
| Site | http://localhost |
| Health check | http://localhost/up |
| Mailpit (caught mail) | http://localhost:8025 |
| Meilisearch | http://localhost:7700 |
| MySQL | 127.0.0.1:3306 (user `sail`, password `password`) |

Run tests with `./vendor/bin/sail test`, and stop everything with `./vendor/bin/sail down`. On Windows, run the `sail` commands from Git Bash or WSL.
