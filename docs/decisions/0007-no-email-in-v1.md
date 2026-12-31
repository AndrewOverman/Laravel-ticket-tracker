# 0007: No email in v1

- **Status:** Accepted
- **Date:** 2026-12-15

## Context

Email notifications, verification and password reset all need a mail provider and, for notifications, a queue worker. That adds cost and setup before any ticket exists.

## Options considered

1. Email from the start: Resend (or similar) plus a queue worker.
2. No email in v1, with artisan commands as escape hatches.

## Decision

No email of any kind in v1:

- Turn off Fortify's **password reset** and **email verification** features, and remove their routes, pages and tests rather than leaving dead UI.
- Add `app:reset-password {email}` as the admin escape hatch.
- The queue stays `sync`: nothing needs a worker.
- Fortify's **two-factor auth and passkeys** stay, since neither needs email.

## Consequences

- The scaffold in PR #2 keeps all Fortify features (the installer defaults), so trimming them is a v1 task.
- Email, notifications and a real queue come back together in v2.
