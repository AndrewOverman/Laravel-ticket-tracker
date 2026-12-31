# 0001: Scope and audience

- **Status:** Accepted
- **Date:** 2026-12-15

## Context

The ticket tracker exists to practise Laravel, PHPUnit and CI/CD at about 8 hours a week. Scope has to stay small enough to finish.

## Options considered

1. Personal tool: just one user. Simplest, but auth and authorization teach little.
2. Small team: any member creates, assigns and works tickets. Real auth and policies, nothing exotic.
3. Help desk: customers submit, staff work. Adds portals, email intake and SLAs.

## Decision

A learning and portfolio project for a small team, in **one shared workspace**: every user sees every ticket, with no multi-tenancy.

## Consequences

- Queries need no tenant scoping, which keeps early tests simple.
- Multi-tenancy is a possible v2 lesson, not a v1 concern.
