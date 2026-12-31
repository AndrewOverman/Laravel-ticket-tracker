# 0006: v1 features

- **Status:** Accepted
- **Date:** 2026-12-15

## Context

Beyond CRUD, each extra feature should teach something specific without dragging in infrastructure.

## Options considered

Comments, a filtered and searchable list, an activity log, labels, file attachments, email notifications.

## Decision

v1 includes:

- **Comments** on tickets (relationships).
- **Ticket list**: 25 per page, filters for status, priority, assignee and a "mine" shortcut, plus text search on title and description (`ILIKE`). Filter state lives in the query string. Implemented as Eloquent query scopes, each with tests.

Deferred to v2: activity log, labels, attachments, email notifications (see 0007).

## Consequences

- `ILIKE` is Postgres-only, so search tests need Postgres (0009: Postgres is used locally too).
- Attachments are out, so v1 needs no file storage.
