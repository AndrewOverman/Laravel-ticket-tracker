# 0008: Repo workflow

- **Status:** Accepted
- **Date:** 2026-12-15

## Context

Working solo, it's tempting to push straight to `main`. That skips the CI gate this project is meant to practise.

## Options considered

1. Push to `main` directly.
2. Feature branches and PRs, with branch protection requiring CI.

## Decision

- All work goes through feature branches and pull requests into `main`.
- Branch protection on `main`: required status checks, no direct pushes. `main` is always deployable.
- Dependabot for Composer, npm and GitHub Actions. Its PRs are reviewed by hand, with no auto-merge.

## Consequences

- Every change exercises CI.
- Branch protection can only name required checks after the CI workflow has run once.
