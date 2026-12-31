# Laravel Ticket Tracker

A ticket management system in the spirit of Jira, ClickUp and TargetProcess,
built as a learning capstone: Laravel, test-first with PHPUnit, CI/CD with
GitHub Actions, deployed to AWS.

## Roadmap (about 8 hours a week)

| Step | What                                                    | Est. | Target        |
| ---- | ------------------------------------------------------- | ---- | ------------- |
| 1    | Repo setup, AGENTS.md, grill session, RFC               | ~8h  | late Dec 2026 |
| 2    | Laravel app, test-first                                 | ~55h | mid Feb 2027  |
| 3    | GitHub Actions CI/CD to AWS (EC2, RDS, S3, OIDC)        | ~50h | late Mar 2027 |
| 4    | Production ownership: logs, alarm, runbook, post-mortem | ~15h | mid Apr 2027  |

## Run it locally

Needs PHP 8.3+, Composer, Node and npm, plus PostgreSQL 18 running natively on your Mac
(decision [0009](docs/decisions/0009-local-database.md)). No Docker.

**One-time PostgreSQL setup** with Homebrew:

```bash
brew install postgresql@18
brew services start postgresql@18      # runs in the background, and again after reboots
echo 'export PATH="/opt/homebrew/opt/postgresql@18/bin:$PATH"' >> ~/.zshrc
export PATH="/opt/homebrew/opt/postgresql@18/bin:$PATH"
createdb laravel                       # development database
createdb testing                       # test database (see phpunit.xml)
```

**App setup:**

```bash
composer install                       # PHP dependencies
npm install                            # JavaScript dependencies
cp .env.example .env                   # local settings; set DB_USERNAME to your macOS username
php artisan key:generate
php artisan migrate
composer dev                           # app server, queue worker, logs and Vite (leave running)
```

Open http://localhost:8000. Run the tests with `php artisan test`. They use the separate
`testing` database, so they never touch your development data. Run `npm run build` once
first, because feature tests render pages that need the built frontend.

## How it's built

See [AGENTS.md](AGENTS.md). Every feature goes grill, test, smallest change, verify.
Decisions are in [docs/decisions](docs/decisions); the design is in
[RFC 0001](docs/rfc-0001-ticket-tracker.md).

## Credits

`.claude/skills/grill-me` and `.claude/skills/grilling` are from
[mattpocock/skills](https://github.com/mattpocock/skills) (MIT).
