# 0009: Local database

- **Status:** Accepted
- **Date:** 2026-12-23

## Context

Production and CI will run Postgres. PR #2's scaffold runs Postgres locally through Sail, which needs Docker. Docker is **not installed** on the development Mac as of 2026-12-15. The grill session assumed SQLite locally.

## Options considered

1. **Sail + Postgres locally (PR #2).** Same database everywhere, so `ILIKE` search (0006) works in local tests. Needs Docker Desktop or an alternative (OrbStack, Colima).
2. **SQLite locally, Postgres in CI.** Nothing to install, but Postgres-only features like `ILIKE` fail locally, and the two databases can drift.
3. **Native Postgres locally** (e.g. Postgres.app or Homebrew), no Docker. Same database everywhere without containers.

## Decision

Option 3: **native PostgreSQL 18** on the Mac, installed with Homebrew (`postgresql@18`). Same major version as CI and production. Two local databases: one for development and a separate one for tests, so `RefreshDatabase` never wipes development data.

## Consequences

- Local tests run against the same database as CI, so Postgres-only features like `ILIKE` (0006) work everywhere.
- No Docker needed. Sail and `compose.yaml` from PR #2 aren't used, and `.env.example` needs to point at `127.0.0.1` rather than the `pgsql` container.
- The test database has to be created by hand once; Sail did that automatically.
- Upgrading Postgres is a manual Homebrew step, so keep its major version in step with CI.
