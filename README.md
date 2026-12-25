# Limelight Studio website

Laravel 12 site for limelightstudio.studio — home page, Lightroom presets store, order admin panel.

- Public: `/`, `/presets.html` (also `/presets`), order + booking forms, signed preset downloads.
- Admin: `/admin` — orders (approve/reject/resend), packages (price, text, preset ZIP), settings (payment numbers, notification email).
- Deploy on cPanel: see [DEPLOY.md](DEPLOY.md).
- `legacy-static/` is the old static site (kept for rollback), `apps-script/` the old Google Sheet backend.

Local:
```bash
composer install && cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan admin:create you@example.com
php artisan serve
php artisan test
```
