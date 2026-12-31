# 0002: Frontend with Inertia, React and TypeScript

- **Status:** Accepted
- **Date:** 2026-12-15

## Context

The UI needs a frontend stack. The learning focus is Laravel and PHPUnit, not a second backend.

## Options considered

1. Blade templates: least JavaScript, but no React.
2. Livewire: server-driven components, Laravel-specific.
3. Inertia + React (official starter kit): Laravel keeps routing, validation and sessions; React renders pages. One app, one repo.
4. Separate React SPA + JSON API with Sanctum: deeper API lesson, roughly doubles the surface for CI/CD and deploys.

## Decision

Inertia + React using Laravel's official React starter kit, **keeping TypeScript**.

## Consequences

- PHPUnit feature tests still cover nearly everything (`assertInertia`).
- `tsc --noEmit` becomes a free CI check.
- No API to design or secure in v1.
