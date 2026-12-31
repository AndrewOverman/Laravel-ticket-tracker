# 0010: CI quality gates

- **Status:** Accepted
- **Date:** 2026-12-15

## Context

CI is roadmap step 3, written by Andrew. This records what it must check, not how.

## Decision

Every PR must pass:

- PHPUnit against Postgres, with at least **80% coverage** (`php artisan test --coverage --min=80`, which needs a coverage driver such as pcov)
- Pint (`--test`)
- Larastan at **level 7** (the starter kit's setting)
- `tsc --noEmit`
- the starter kit's frontend lint and format check
- a successful production build of the frontend

## Consequences

- The 80% floor keeps tests honest without chasing 100%.
- Larastan can be raised later, never lowered without a new decision.
