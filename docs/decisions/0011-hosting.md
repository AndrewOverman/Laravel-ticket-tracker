# 0011: Hosting and deployment target

- **Status:** Proposed
- **Date:** 2026-12-15

## Context

The roadmap (README) plans **step 3 as GitHub Actions CI/CD to AWS** (EC2, RDS, S3, OIDC). The grill session on 2026-12-15 separately chose a **$0** setup. These conflict.

## Options considered

1. **AWS, as the roadmap says.** EC2, RDS, S3 and OIDC are the most transferable skills. Costs money once any free allowance runs out, and it's the most setup.
2. **Render Free + Neon Free Postgres** (from the grill). $0 indefinitely, deployed as a Docker image from GHCR via a deploy hook. Trade-offs: about a 1-minute cold start after 15 minutes idle, no persistent disk, and less infrastructure learning.

## Decision

Open. Decide before roadmap step 3.

## Consequences

- Option 1 keeps the roadmap. Check current AWS free-tier terms and set a billing alarm first.
- Option 2 means rewriting roadmap step 3, and fits the no-email, no-worker v1 (0007).
