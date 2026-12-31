# 0013: CI workflow details

- **Status:** Accepted
- **Date:** 2026-12-30

## Context

0010 lists what every PR must pass, but not how CI runs it. Before Andrew writes the workflow, the details needed pinning down: scope, triggers, versions, job layout and branch protection.

Two facts shaped the answers:

- The frontend build needs PHP. The Wayfinder Vite plugin runs Artisan to generate `resources/js/wayfinder/`, which is gitignored, so `tsc`, lint and the build all need PHP and `composer install` as well as Node.
- No coverage driver was installed locally, so nobody knew whether the project met the 80% floor. pcov is now installed. Coverage on 2026-12-30 was 94.2%.

## Options considered

1. **Scope:** CI and CD together (roadmap step 3), or CI now and CD once hosting (0011) is decided.
2. **PHP:** 8.5 only, or a matrix of 8.3 and 8.5 to cover `composer.json`'s `^8.3`.
3. **Layout:** one job running everything in sequence, or separate backend and frontend jobs.
4. **Commands:** call `composer test` once, or run each tool as its own step.
5. **Dependabot (0008):** in the same PR as CI, or after it.

## Decision

**Scope and triggers**

- **CI only.** CD gets its own grill once 0011 is decided.
- CI runs on every pull request into `main` and on every push to `main`.

**Versions**

- **PHP 8.5 only.** `composer.json` still says `^8.3`, but versions below 8.5 are untested.
- **Node 26**, hardcoded in the workflow.

**Workflow**

- File `.github/workflows/ci.yml`, workflow name `CI`.
- Two jobs that run in parallel, each tool as its own named step:

| Job        | Setup                                         | Steps                                                      |
| ---------- | --------------------------------------------- | ---------------------------------------------------------- |
| `backend`  | Postgres service, PHP 8.5 with pcov, Composer | Pint (`--test`), Larastan, PHPUnit (`--coverage --min=80`) |
| `frontend` | PHP 8.5 and Composer (for Wayfinder), Node 26 | `tsc --noEmit`, `vp check`, production build               |

- Actions are pinned to major version tags (for example `actions/checkout@v5`). npm is cached through `setup-node`. No Composer cache until CI feels slow.

**Branch protection** (after the workflow's first green run)

- Require a pull request to merge into `main`.
- Require the `backend` and `frontend` checks to pass.
- 0 required approvals, because GitHub doesn't let you approve your own PR.
- The rules apply to admins too, so nobody pushes straight to `main`.

**Order of work**

1. Andrew writes `ci.yml` on its own branch, and it goes green.
2. Turn on branch protection.
3. Add Dependabot in a separate PR, so CI checks its PRs from the start.

## Consequences

- A failing PR shows which half broke (`backend` or `frontend`) and which tool, straight from the checks list.
- `composer test` doesn't check coverage, so a drop below 80% only shows up in CI unless you run `php artisan test --coverage --min=80` locally.
- The frontend job installs PHP as well as Node, so it's slower than a Node-only job.
- Supporting PHP 8.3 or 8.4 would need a matrix, decided together with the production PHP version in 0011.
- Refines 0010; 0010 stays Accepted.
