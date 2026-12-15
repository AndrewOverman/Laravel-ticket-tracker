# Laravel Ticket Tracker

A ticket management system in the spirit of Jira, ClickUp and TargetProcess,
built as a learning capstone: Laravel, test-first with PHPUnit, CI/CD with
GitHub Actions, deployed to AWS.

## Roadmap (about 8 hours a week)

| Step | What | Est. | Target |
|------|------|------|--------|
| 1 | Repo setup, AGENTS.md, grill session, RFC | ~8h | late Dec 2026 |
| 2 | Laravel app, test-first | ~55h | mid Feb 2027 |
| 3 | GitHub Actions CI/CD to AWS (EC2, RDS, S3, OIDC) | ~50h | late Mar 2027 |
| 4 | Production ownership: logs, alarm, runbook, post-mortem | ~15h | mid Apr 2027 |

## How it's built
See [AGENTS.md](AGENTS.md). Every feature goes grill, test, smallest change, verify.
Decisions are in [docs/decisions](docs/decisions); the design is in
[RFC 0001](docs/rfc-0001-ticket-tracker.md).

## Credits
`.claude/skills/grill-me` and `.claude/skills/grilling` are from
[mattpocock/skills](https://github.com/mattpocock/skills) (MIT).
