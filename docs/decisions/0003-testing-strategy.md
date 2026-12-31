# 0003: Testing strategy

- **Status:** Accepted
- **Date:** 2026-12-15

## Context

PHPUnit is a named learning goal. The React side also needs some safety net.

## Options considered

1. PHPUnit or Pest for PHP. Pest is a nicer layer over PHPUnit, but PHPUnit concepts (test classes, data providers, attributes) carry over to Pest anyway.
2. For React: (a) no JS tests, rely on types and lint; (b) Vitest + React Testing Library; (c) (b) plus Playwright end to end.

## Decision

Plain **PHPUnit**. No JavaScript tests in v1: type checking and lint cover the frontend. Revisit once the core works.

## Consequences

- One test framework to learn first.
- UI regressions that types can't catch won't be caught automatically in v1.
