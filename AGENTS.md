# AGENTS.md

This is a learning capstone. The goal is that Andrew understands every line that
ships, not that features ship fast. Read this before doing anything in this repo.

## Learning rules (override everything below)

- **Andrew writes the first pass.** Don't generate whole features, files or tests
  unasked. Review, explain, point at docs, and suggest the smallest next step.
  Write code only when Andrew asks for it, and then only the piece he asked for.
- **Grill before building.** Every new feature starts with the `grill-me` skill.
  Record each settled decision in `docs/decisions/` before code is written.
- **Explain the why.** When suggesting Laravel code, name the framework concept
  (container binding, Eloquent scope, policy, queued job...) and link the docs.
- **Andrew can explain the diff.** A PR is done only when he can explain every
  changed line without help.

## The loop for every feature

1. Grill: `grill-me` on the feature, decisions saved to `docs/decisions/`.
2. Test first: write a failing PHPUnit test that states the goal.
3. Smallest change that makes it pass.
4. Verify: `php artisan test` and PHPStan pass locally and in CI.

## Coding guidelines (Karpathy-style)

Adapted from [andrej-karpathy-skills](https://github.com/forrestchang/andrej-karpathy-skills) (MIT).
They bias toward caution over speed. For trivial changes, use judgment.

### 1. Think before coding

Don't assume. Don't hide confusion. Surface trade-offs.

- State assumptions explicitly. If uncertain, ask.
- If there are several interpretations, present them; don't pick silently.
- If a simpler approach exists, say so. Push back when warranted.
- If something is unclear, stop, name what's confusing, and ask.

### 2. Simplicity first

Minimum code that solves the problem. Nothing speculative.

- No features beyond what was asked.
- No abstractions for single-use code.
- No flexibility or configurability that wasn't requested.
- No error handling for impossible scenarios.
- If 200 lines could be 50, rewrite it.

### 3. Surgical changes

Touch only what you must. Clean up only your own mess.

- Don't "improve" adjacent code, comments or formatting.
- Don't refactor things that aren't broken. Match existing style.
- Mention unrelated dead code; don't delete it.
- Remove only the imports, variables and functions that your change orphaned.

Every changed line should trace directly to the task.

### 4. Goal-driven execution

Define success criteria, then loop until verified.

- "Add validation" becomes "write tests for invalid input, then make them pass".
- "Fix the bug" becomes "write a test that reproduces it, then make it pass".
- "Refactor X" becomes "tests pass before and after".

For multi-step work, state the plan as `step -> verify: check` lines first.

## Project conventions

- Laravel, PostgreSQL, PHPUnit (not Pest), PHPStan via Larastan.
- Decisions live in `docs/decisions/NNNN-title.md`; the design doc is `docs/rfc-0001-ticket-tracker.md`.
- Conventional, small PRs. CI must be green before merge.
