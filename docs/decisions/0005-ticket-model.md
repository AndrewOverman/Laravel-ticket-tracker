# 0005: Ticket model and status workflow

- **Status:** Accepted
- **Date:** 2026-12-15

## Context

Plain CRUD gives little to unit test. A ticket needs real business rules.

## Options considered

1. Free status changes: any status to any other.
2. Enforced state machine: only listed transitions are allowed.

## Decision

A ticket has a title, description, **status**, **priority**, **reporter** (its creator) and an optional **assignee**. Tickets are **soft deleted**.

- `Status` is a PHP backed enum with an enforced state machine: `open → in_progress → resolved → closed`. Reopening goes back to `open`. Other transitions are rejected.
- `Priority` is a backed enum: low, medium, high, urgent.

## Consequences

- The transition rules are pure logic and easy to unit test.
- Soft deletes need `withTrashed()` wherever deleted tickets matter. v1 has no restore screen.
