# 0014: Migrations are append-only after merge

- **Status:** Accepted
- **Date:** 2026-12-30

## Context

Soft deletes (0005, issue #8) need a `deleted_at` column on `tickets`. The `create_tickets_table` migration is already merged into `main`. Adding the column to that file would work today, since nothing is deployed yet. But Laravel runs each migration file only once per database, so a database that has already run the file would never get the change.

## Options considered

1. Edit a merged migration whenever nothing important has run it yet.
2. Never edit a merged migration. Every schema change after merge is a new migration.

## Decision

- A migration can be edited freely **until its PR merges**.
- After merge it's **append-only**: change the schema with a new migration, for example `add_soft_deletes_to_tickets_table`.

## Consequences

- Every database, whether local, CI or a future production one, reaches the same schema by running the same migrations in order.
- The schema's history shows each change, with the commit and PR that made it.
- There are more migration files than if they were edited in place.
- Squashing migrations later (`php artisan schema:dump`) needs its own decision.
