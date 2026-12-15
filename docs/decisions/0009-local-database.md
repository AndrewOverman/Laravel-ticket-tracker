# 0009: Local database

- **Status:** Proposed
- **Date:** 2026-12-15

## Context
Production and CI will run Postgres. PR #2's scaffold runs Postgres locally through Sail, which needs Docker. Docker is **not installed** on the development Mac as of 2026-12-15. The grill session assumed SQLite locally.

## Options considered
1. **Sail + Postgres locally (PR #2).** Same database everywhere, so `ILIKE` search (0006) works in local tests. Needs Docker Desktop or an alternative (OrbStack, Colima).
2. **SQLite locally, Postgres in CI.** Nothing to install, but Postgres-only features like `ILIKE` fail locally, and the two databases can drift.
3. **Native Postgres locally** (e.g. Postgres.app or Homebrew), no Docker. Same database everywhere without containers.

## Decision
Open. Leaning towards option 1 if installing Docker is acceptable, because 0006's search depends on Postgres.

## Consequences
- Option 1 or 3: local tests match CI.
- Option 2: search needs a database-agnostic implementation, or its tests only run in CI.
