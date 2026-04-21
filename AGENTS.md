# Repository Guidelines

## Project Structure & Module Organization
This repository is a Laravel 11 application with domain modules under `Modules/` and shared framework code under `app/`.
- `app/`: shared controllers, jobs, services, traits, and helpers.
- `Modules/<Domain>Management|<Domain>Module/`: domain-owned `Entities`, `Service`, `Repository`, `Http`, `Routes`, and `Database`.
- `routes/`: root route entry points (`api.php`, `web.php`, etc.).
- `tests/Feature` and `tests/Unit`: test suites aligned to module names.
- `resources/` and `public/`: Blade views, language files, and frontend assets.

## Build, Test, and Development Commands
- `composer install && npm install`: install PHP and frontend dependencies.
- `cp .env.dev .env && php artisan key:generate`: initialize local environment.
- `docker compose up -d`: start local stack (app dependencies, DB, Redis).
- `php artisan serve`: run the app locally.
- `npm run dev` or `npm run watch`: compile frontend assets via Laravel Mix.
- `php artisan migrate`: apply database migrations.
- `php artisan run:test`: run the full project test command.
- `php artisan run:test --format=html`: generate HTML test report.
- `php artisan scribe:generate`: rebuild API documentation.

## Coding Style & Naming Conventions
Follow PSR-12 and format PHP with Laravel Pint (`vendor/bin/pint`).
- Indentation: 4 spaces (`.editorconfig`), UTF-8, LF endings.
- PHP: `StudlyCase` classes, `camelCase` methods/variables.
- Database: `snake_case` tables/columns.
- Tests: name files as `*Test.php` and keep module paths mirrored (example: `tests/Unit/TripManagement/...`).

## Testing Guidelines
Use PHPUnit (configured in `phpunit.xml`).
- Unit tests: `tests/Unit`.
- Feature tests: `tests/Feature`.
- Focus coverage on `app/` and `Modules/` (as reflected in `codecov.yml`).
- Keep tests deterministic; mock external gateways/services and avoid live API calls.

## Commit & Pull Request Guidelines
Recent history favors Jira-linked branch/commit naming (for example, `Feat/ogt-457-3`) and test-related commits (`implement unit test`).
- Keep commits small and scoped to one concern.
- Include ticket ID in branch/PR title when available.
- PRs should use `.github/pull_request_template.md`: link Jira ticket and describe the change clearly.
- Add test evidence (commands run, output summary, screenshots for UI changes).
