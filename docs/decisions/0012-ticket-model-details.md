# 0012: Ticket model details

- **Status:** Accepted
- **Date:** 2026-12-23

## Context

0005 set the ticket's fields, a `Status` state machine and soft deletes. Before writing the first test, the details needed pinning down: validation, the exact transitions, how status changes are enforced, assignment, and what happens when a user deletes their account (the starter kit lets users do that).

## Options considered

1. **Transitions:** a permissive table with shortcuts (`open → closed` for won't-fix, `in_progress → open` to stop work), or the core path only.
2. **Where the rules live:** on the `Status` enum, a separate state-machine class, or a package.
3. **Enforcing them:** allow `status` to be mass-assigned and trust callers, or make `transitionTo()` the only way to change it.
4. **Deleted users:** cascade-delete their tickets, block deletion, or keep the tickets and null the reference.
5. **Storage:** native Postgres enum types, or string columns cast to PHP enums.

## Decision

**Fields and validation**

- **Title:** required, 3–120 characters, trimmed.
- **Description:** required, not blank, at most 10,000 characters.
- **Priority:** `low`, `medium`, `high`, `urgent`. Defaults to `medium` and can be chosen at creation.
- **Status:** always starts as `open` and can't be chosen at creation.
- `status` and `priority` are **string columns** cast to the `Status` and `Priority` PHP enums.

**Status transitions**, core path only:

| From          | Allowed to                |
| ------------- | ------------------------- |
| `open`        | `in_progress`             |
| `in_progress` | `resolved`                |
| `resolved`    | `closed`, `open` (reopen) |
| `closed`      | `open` (reopen)           |

- The rules live on the `Status` enum: `$from->canTransitionTo($to)`.
- Status changes **only** through `$ticket->transitionTo($status)`, which throws on an invalid move. `status` isn't fillable.

**Assignment**

- Any user can be assigned, including yourself. Unassigning is allowed.
- Assigning someone doesn't change the status.

**Deleted users**

- Tickets a deleted user was **assigned** become unassigned (`assignee_id` nullable, `nullOnDelete`).
- Tickets a deleted user **reported** are kept, shown as "Deleted user" (`reporter_id` nullable, `nullOnDelete`).

**First slice**
One PR, data only: migration, `Ticket` model, `Status` and `Priority` enums, factory, relationships to `User`, and unit tests for every row of the transition table. No routes, controllers or UI.

## Consequences

- Every transition rule is a pure function on an enum, so it can be unit tested without a database.
- Forms can't skip the state machine by sending `status`, because it isn't fillable.
- A won't-fix or duplicate ticket can't be closed directly. It stays `open` or walks the full path. A shortcut needs a new decision that supersedes this one.
- Code that shows a ticket's reporter must handle `null` ("Deleted user").
- Adding a status or priority value doesn't need a database enum migration, only a code change, plus a data migration if existing rows change.
- Refines 0005; 0005 stays Accepted.
