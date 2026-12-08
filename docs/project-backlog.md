# Project Backlog — document-request-system

Prioritised follow-up work identified during Laboratory 10 (monitoring and incident
response). Items are ordered by priority; each states why it exists and what
"done" looks like.

**Repository:** https://github.com/guraycha03/document-request-system
**Branch:** `feature/lab8-lab9`
**Last reviewed:** 2026-12-08

---

## P1 — Required for the next laboratory

| ID | Item | Why | Acceptance criteria |
|---|---|---|---|
| B-01 | **Backup and restore procedure** | Laboratory 11 exercises `mysqldump` / restore into a separate database. Today there is no scripted or documented procedure. | A non-secret script plus runbook that takes a consistent backup, restores it into a differently named database, and verifies row counts. SQL dumps stay out of Git. |
| B-02 | **Automated tests for the health endpoints** | `/health/live` and `/health/ready` are the probes everything depends on, but nothing fails if a future change breaks them. | Feature tests assert `200 {"status":"live"}` for liveness and assert readiness returns `503` when the database is unreachable. |
| B-03 | **Make `SESSION_DRIVER=file` a project rule, not a local edit** | The Lab 10 outage showed a database-backed session kills *liveness* in middleware. The fix currently lives only in the git-ignored `.env.container`. | The value is documented in `.env.example` and in the runbook, and a test or checklist item prevents it being reintroduced. |

## P2 — Reliability and operability

| ID | Item | Why | Acceptance criteria |
|---|---|---|---|
| B-04 | **Give the checker a real alert destination** | `monitoring/health-check.sh` evaluates SLOs and suppresses duplicates correctly, but only writes to stdout. Nobody is paged unless a human is watching the terminal. | Alerts reach a configured destination (email, webhook or desktop notification) with the same single-notification-per-outage guarantee. |
| B-05 | **Wire readiness into the container healthcheck** | `request-db` is marked healthy by Docker, but the application-level readiness probe is only checked manually. | `compose.yaml` healthcheck hits `/health/ready`, so an unhealthy instance is visible in `docker compose ps`. |
| B-06 | **Log rotation and retention** | `storage/logs/laravel.log` grows without bound and is excluded from Git, so there is no retention policy. | Rotation configured, retention stated in the runbook, and no credentials or personal data written to logs. |
| B-07 | **HTTPS on the staging target** | The configuration audit reported no listener on 443 and no TLS endpoint. | Either TLS is terminated in front of `request-web`, or the limitation is recorded as an accepted risk with an owner. |

## P3 — Quality and delivery

| ID | Item | Why | Acceptance criteria |
|---|---|---|---|
| B-08 | **Run `php artisan test` on every push** | The release rehearsal runs tests by hand; nothing prevents a regression reaching the branch. | CI runs the suite against a dedicated test database and blocks on failure. |
| B-09 | **Remove stray files from the working tree** | `cd`, `findstr` and `notepad` were created accidentally in the repository root by shell redirection and show up as untracked noise in `git status`. | Files removed, and `.gitignore` tightened so shell builtins cannot be created as files. |
| B-10 | **Split environment configuration from secrets** | `.env.container` carries both real settings and session/DB behaviour, and cannot be reviewed in Git. | Non-secret defaults live in a committed example file; only actual secrets remain ignored. |

## P4 — Nice to have

| ID | Item | Why | Acceptance criteria |
|---|---|---|---|
| B-11 | **Basic request metrics** | We can count rows but cannot see request volume, error rate or latency over time. | Counters for created / approved / denied requests, exposed in a form that can be scraped or logged. |
| B-12 | **Document the two-runtime setup** | This workstation runs a container app on `:8080` and a host app on `:8000` against different databases, which caused several evidence commands to be run against the wrong database. | A short note in `docs/` stating which runtime to use for which task. |

---

## Ownership

| Role | Person | Responsibilities |
|---|---|---|
| Driver | Charisse G. Guray | Executes commands, produces evidence |
| Reviewer | Samantha Bianca Germina | Reviews output, verifies evidence, records decisions |

Roles were exchanged during Laboratory 10 before the incident simulation; they
should be agreed again at the start of each laboratory.

---

*Sanitized backlog: contains no credentials, tokens, keys, connection strings or
database exports.*
