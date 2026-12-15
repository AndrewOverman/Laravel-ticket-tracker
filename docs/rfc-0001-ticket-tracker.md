# RFC 0001: Ticket Tracker

- **Author:** Andrew Overman
- **Status:** Draft (filled in from the 2026-12-15 grill session)

## Problem
A capstone project to learn Laravel, PHPUnit and CI/CD by building something real but small. A ticket tracker has clear rules, relationships and permissions without needing a large UI.

## Goals and non-goals
**Goals**
- Ship a small-team ticket tracker that Andrew can explain line by line.
- Practise test-first Laravel: Policies, enums, query scopes, Form Requests, feature tests.
- Run every change through CI on pull requests.

**Non-goals for v1** (0006, 0007)
- Email of any kind: notifications, verification, password reset.
- Activity log, labels, attachments.
- Multi-tenancy (0001).
- JavaScript tests (0003).

## Users and roles
One shared workspace with two roles (0001, 0004):
- **Member:** the default for new users. Views, creates and comments on any ticket. Changes any ticket's status, priority or assignee. Edits title and description only on tickets they reported.
- **Admin:** everything a member can do, plus editing any ticket, deleting tickets and deleting any comment. Created with `php artisan app:make-admin {email}`.

Registration is open. With no email in v1, `php artisan app:reset-password {email}` replaces self-service password reset.

## Domain model
- **User**: from the starter kit, plus a role (admin or member).
- **Ticket** (0005): title, description, `status`, `priority`, `reporter_id`, nullable `assignee_id`, soft deletes.
- **Comment** (0006): belongs to a ticket and an author.

Status state machine (0005):

```
open ──▶ in_progress ──▶ resolved ──▶ closed
  ▲                         │            │
  └──────── reopen ─────────┴────────────┘
```

Priority: low, medium, high, urgent.

## Key flows
1. **Register and log in** through Fortify. Two-factor auth and passkeys are available. Password reset and email verification are off.
2. **Create a ticket.** The reporter is the current user, the status starts at `open`, and the assignee is optional.
3. **Work a ticket.** Change status (only valid transitions), priority or assignee. Comment.
4. **Find tickets.** A paginated list (25 per page) filtered by status, priority, assignee or "mine", with `ILIKE` search on title and description. Filters live in the query string.
5. **Admin tasks.** Edit or delete any ticket, delete any comment, promote users from the CLI.

## Architecture
- Laravel 13 with the official React starter kit: Inertia, React, TypeScript, Tailwind (0002).
- Fortify handles authentication.
- Postgres in CI and production. The local database is still open (0009).
- `sync` queue: no background worker in v1 (0007).

## Testing strategy
- PHPUnit only (0003). Write the test first for every feature (AGENTS.md).
- **Unit tests:** status transitions, enums.
- **Feature tests:** every Policy rule with allow and deny cases, Form Request validation, query scopes for filters and search, artisan commands.
- **CI gates** (0010): PHPUnit on Postgres with at least 80% coverage, Pint, Larastan level 7, `tsc`, frontend lint and format, production build.

## Deployment and operations
Roadmap step 3. The CI gates are settled (0010). The hosting target is open (0011): AWS as the roadmap plans, or Render Free with Neon Free from the grill session. Branch protection and Dependabot follow 0008.

## Alternatives considered
- Blade, Livewire, or a separate SPA with an API instead of Inertia + React (0002).
- Pest instead of PHPUnit (0003).
- Free-form status changes instead of a state machine (0005).
- Email notifications in v1 (0007).

## Open questions
- **Local database (0009):** install Docker for Sail and Postgres, use native Postgres, or use SQLite locally?
- **Hosting (0011):** AWS as the roadmap plans, or $0 hosting on Render and Neon?
- **PR #2 vs 0007:** the scaffold keeps every Fortify feature. Removing password reset and email verification is a v1 task.
