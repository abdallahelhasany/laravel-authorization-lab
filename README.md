# Laravel Authorization Lab

A teaching lab for authorization in Laravel: RBAC, ABAC, ownership and context rules, with a Permission Explorer that explains every decision.

## Run
    composer setup   # installs, creates .env, key, sqlite, migrates and seeds
    # or manually:
    composer install
    cp .env.example .env && php artisan key:generate
    touch database/database.sqlite
    php artisan migrate --seed
    php artisan serve --port=8004

Demo users (password `password`): aisha (admin), omar (manager), salma and karim (staff), mona (auditor).

## How decisions work
`App\Support\Authorization\AuthorizationEngine` runs small rule classes in order: context guards (business hours, trusted network, impersonation, step-up), ownership, RBAC, then ABAC (department match, clearance). A deny ends the check. An RBAC grant is confirmed by the ABAC rules. The `DocumentPolicy` delegates to the engine, so Gate/`@can` and the Permission Explorer always agree. Thresholds live in `config/authz.php`.

Ownership is read from `documents.owner_id`, which is not mass-assignable and is set by the server.

Tests: `php artisan test`
