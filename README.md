# Vattaman Smart HR & Attendance System

A Laravel 13 attendance, leave, task, and work schedule management system featuring **Dynamic QR Code** scanning, role-based access control (RBAC), audit logging, and an integrated AI assistant.

## Core Stack

- **Backend:** PHP 8.3+, Laravel 13, Laravel Pint, PHPUnit 12
- **Frontend:** Blade Templates, Tailwind CSS v4, Alpine.js, HTML5 QR Scanner, PWA
- **Database:** MySQL / TiDB Cloud (Production), SQLite (Tests)
- **AI Assistant:** `VattamanAiService` (Gemini API with database-backed fallback, throttled at 30 req/min)

## Documentation

Full technical documentation is available in [`docs/`](./docs/README.md):

- [Overview & Quick Start](./docs/README.md)
- [Architecture](./docs/architecture.md)
- [Workflows & Flows](./docs/flows.md)
- [Database Schema & ERD](./docs/database.md)
- [Features Inventory](./docs/features.md)
- [API & Routes](./docs/api-routes.md)
- [Deployment](./docs/deployment.md)

## Quick Start

```bash
git clone https://github.com/tola-12/vattaman-app.git
cd vattaman-app

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate

php artisan migrate --seed
php artisan serve
```

## Testing & Formatting

```bash
php artisan test --compact
vendor/bin/pint --dirty --format agent
```

All **78 tests** (263 assertions) pass with zero deprecations.
