# 0004: Roles and permissions

- **Status:** Accepted
- **Date:** 2026-12-15

## Context

A small team needs some authorization, enough to make Policies and their tests meaningful.

## Options considered

1. Everyone equal: nothing to test.
2. Admin and member: two roles, no permissions package.
3. Fine-grained roles (reporter, agent, manager): more realistic, much more surface.

## Decision

Two roles, **admin** and **member**. New users are members. Rules:

| Action                                            | Member           | Admin      |
| ------------------------------------------------- | ---------------- | ---------- |
| View and create tickets                           | yes              | yes        |
| Change status, priority or assignee on any ticket | yes              | yes        |
| Edit title and description                        | own tickets only | yes        |
| Delete a ticket                                   | no               | yes        |
| Comment                                           | yes              | yes        |
| Edit or delete a comment                          | own only         | delete any |

Each rule is a Policy method with allow and deny tests.

## Consequences

- Registration stays open. The first admin is made with an artisan command (e.g. `app:make-admin {email}`).
- Per-ticket or per-team permissions would need a redesign.
