# Laboratory 9 — Configuration Audit Report

**Project:** document-request-system (Laravel staging release recovered from Laboratory 8)
**Repository:** https://github.com/guraycha03/document-request-system
**Branch:** `feature/lab8-lab9`
**Report date:** 2026-12-06
**Evidence screenshots:** `C:\Projects\_lab_activities\lab_9` (`Lab09_*.png`) — included in the Word submission, not committed to Git.

---

## 1. Starting environment

| Item | Value | Evidence |
|---|---|---|
| Recovered revision (Lab 8 known-good) | `e053618d5d982af33a66013373cbb7eb977f86e6` (commit `e053618 laboratory_8`) | `Lab09_01_Starting-Environment.png` |
| Branch | `feature/lab8-lab9` | `Lab09_01_Starting-Environment.png` |
| Staging target | `http://127.0.0.1:8080` (nginx → PHP-FPM) | `Lab09_01_Starting-Environment.png` |
| Laravel version | Framework 13.33.0 | `Lab09_01_Starting-Environment.png` |
| Services | `request-app` (php-fpm), `request-db` (mysql:8.0, healthy), `request-web` (nginx:1.27-alpine) | `Lab09_01_Starting-Environment.png` |
| Partner roles | Driver: Charisse Guray (ran Phases 1–4) · Reviewer: Samantha Bianca Germina (verified baseline, both task runs, drift correction) — roles exchanged before drift verification per instruction #1 | *[confirm with partner]* |

---

## 2. Configuration as code — concepts applied (instruction #2)

- **Infrastructure as code** describes resources (containers, networks, published ports) declaratively in `docker-compose.yml`, so the environment is reproducible instead of hand-built.
- **Configuration as code** controls application settings from version-controlled files: the **declarative baseline** in this activity is `config-audit/baseline.example` (what the settings *should* be), and the **imperative checks** are the commands in `config-audit/audit.sh` (what the settings *actually are*, read from the running application via `config()` in app context).
- **Idempotence:** running the configuration task again produces the same end state — `chmod 750` applied twice leaves mode `750` both times (Section 7), so re-runs are safe.
- **Drift** appears when the effective setting differs from the baseline: forcing `APP_DEBUG=true` made the effective value differ from `APP_DEBUG=false`, and the audit reported the required `debug_off` check as `FAIL` with exit code 1 (Section 8).

---

## 3. Baseline (nonsecret)

Version-controlled at [`config-audit/baseline.example`](../config-audit/baseline.example). It records approved values only — no credentials:

| Key | Approved value |
|---|---|
| `APP_ENV` / `APP_DEBUG` | `local` / `false` |
| `APP_URL` | `http://127.0.0.1:8080` |
| `EXPECTED_DOCUMENT_ROOT` | `/var/www/public` |
| `WRITABLE_PATHS` | `storage,bootstrap/cache` |
| `EXPECTED_SERVICE_USER` / `GROUP` | `laravel` / `laravel` |
| `DB_CONNECTION` / `DB_HOST` / `DB_PORT` | `mysql` / `db` / `3306` |
| `DB_DATABASE` / `DB_USERNAME` | `laravel_request_container_db` / `container_user` |
| `DB_HOST_EXPECTED_PRIVATE` | `true` |
| `APPROVED_EXPOSED_PORTS` | `127.0.0.1:8080->80/tcp` |
| `DB_PORT_PUBLISHED` | `false` |
| `TLS_ENDPOINT`, `TLS_RENEWAL_OWNER`, `PATCHING_OWNER`, `FIREWALL_OWNER` | `UNVERIFIED` (documentation fields — see Section 5) |

Evidence: `Lab09_02_Baseline-and-Audit-PASS.png` (or `Lab09_02a` / `Lab09_02b` if split).

---

## 4. Audit script

Version-controlled at [`config-audit/audit.sh`](../config-audit/audit.sh). Contract (instruction #4):

- Prints `<check_name>  PASS|FAIL|UNVERIFIED` per check; **exits 1** if any *required* check fails.
- Reads effective settings with `config()` inside the application context (via `php artisan tinker --execute`), compares them to the baseline.
- Reports **presence only** for secrets (`app_key_present`), never raw environment variables, credentials, or cached configuration.

Core helper excerpt:

```sh
status() {
  check_name="$1"
  result="$2" # PASS|FAIL|UNVERIFIED
  required="$3" # required|optional
  printf '%s  %s\n' "$check_name" "$result"
  if [ "$required" = "required" ] && [ "$result" = "FAIL" ]; then
    FAILURES=$((FAILURES + 1))
  fi
}
...
if [ "$FAILURES" -gt 0 ]; then
  echo "# result: FAIL ($FAILURES required check(s) failed)"
  exit 1
fi
echo "# result: OK"
exit 0
```

Baseline audit run (instruction #3/#4 evidence):

```
# Config audit
# baseline: config-audit/baseline.example
# date: 2026-12-06T08:15:45Z
debug_off  PASS
app_key_present  PASS
database_access_scope  PASS
document_root  PASS
writable_paths  PASS
service_identity  PASS
exposed_ports  UNVERIFIED
tls_patching_responsibility  UNVERIFIED
# result: OK
```

---

## 5. Permission and exposure checklist (instruction #5)

| # | Control | Expected condition | Observed result | Evidence | Status |
|---|---|---|---|---|---|
| 1 | Debug mode | `APP_DEBUG=false` (baseline) | Effective `config('app.debug')` = `false`; audit `debug_off` PASS | `Lab09_02…`, `Lab09_05…1/2` | **PASS** |
| 2 | Document root | Web server serves Laravel `public/` | `nginx -T`: `root /var/www/public;` and `listen 80;` | `Lab09_03_Environment-Inspection1.png` | **PASS** |
| 3 | Writable paths | `storage/` + `bootstrap/cache/` writable by the service account | `stat`: both `777 root root` (disposable staging container); touch test as `laravel` → `WRITABLE-OK`; audit `writable_paths` PASS | `Lab09_03_Environment-Inspection1.png` | **PASS** |
| 4 | Least privilege — service identity | App runs under approved restricted identity | `id` → `uid=1000(laravel) gid=1000(laravel)` (non-root); audit `service_identity` PASS | `Lab09_03_Environment-Inspection1.png` | **PASS** |
| 5 | Database exposure | MySQL accepts only intended private connections; runtime account least privilege | `DB_HOST=db` (Compose-internal); DB port `3306/tcp` **not published to host**; `SHOW GRANTS` for `container_user`: `USAGE` on `*.*` + `ALL PRIVILEGES` on `laravel_request_container_db.*` only; audit `database_access_scope` PASS | `Lab09_03_Environment-Inspection1.png` / `…2.png` | **PASS** |
| 6 | Firewall / exposed ports | Only approved ports exposed; identify unnecessary services | `docker compose ps`: only `127.0.0.1:8080->80/tcp` published; app `9000/tcp` and db `3306/tcp` internal-only. All three containers (app, db, web) are required — **no unnecessary service identified**. Script reports `UNVERIFIED` because it cannot observe host-side bindings from inside the container; manual evidence above closes the check. | `Lab09_03_Environment-Inspection1.png` / `…2.png` | **PASS** (manual evidence; script = UNVERIFIED) |
| 7 | TLS | Certificate hostname + expiry for approved HTTPS endpoint | **No TLS endpoint exists on this target** — `Test-NetConnection 127.0.0.1 -Port 443` → `False`; staging target is plain HTTP on 8080; baseline `TLS_ENDPOINT=UNVERIFIED` | `Lab09_03_Environment-Inspection2.png` | **UNVERIFIED** (no HTTPS endpoint configured on this target) |
| 8 | Patch responsibilities | Record who handles cert renewal, firewall controls, patches | Baseline documentation fields `TLS_RENEWAL_OWNER`, `FIREWALL_OWNER`, `PATCHING_OWNER` = `UNVERIFIED` — owner to be assigned by the staging/instructor owner | `config-audit/baseline.example` | **UNVERIFIED** (documentation gap, intentionally recorded) |
| 9 | Secret handling | No secrets in Git or output; APP_KEY exists | Audit `app_key_present` PASS (**presence only**); `.env*`, keys, tokens and DB exports are gitignored and absent from `git status`; baseline contains no credentials | `Lab09_06_Git-Commit-and-Push.png` | **PASS** |

---

## 6. Repeat-run evidence — configuration task run twice (instruction #6)

Task: `chmod 750` on the instructor-created scratch directory `/tmp/lab9-permissions-demo` (owned by the lab account), applied twice.

| Step | Command (container: `app`) | Output |
|---|---|---|
| Before | `mkdir -p /tmp/lab9-permissions-demo && stat -c '%a %U %G' /tmp/lab9-permissions-demo` | `755 laravel laravel` |
| Run 1 | `chmod 750 /tmp/lab9-permissions-demo && stat -c '%a %U %G' /tmp/lab9-permissions-demo` | `750 laravel laravel` |
| Run 2 | `chmod 750 /tmp/lab9-permissions-demo && stat -c '%a %U %G' /tmp/lab9-permissions-demo` | `750 laravel laravel` |

**Result:** mode and ownership after run 2 match run 1 → the task is **idempotent**.

Evidence: `Lab09_04_Permissions-Before-Run1-Run2.png`

---

## 7. Drift correction (instructions #7–8)

The drift was introduced **only for the audit process** (`docker compose exec -e APP_DEBUG=true`) — no `.env` file was modified and nothing persistent was written; the container returns to its baseline state on the next run.

| Step | Action | Result |
|---|---|---|
| 1. Passing baseline | Run `audit.sh` normally | `debug_off PASS` … `# result: OK` (exit 0) |
| 2. Introduced change | Run `audit.sh` with `APP_DEBUG=true` | `debug_off FAIL` … `# result: FAIL (1 required check(s) failed)` (exit 1) |
| 3. Restored setting | Remove override, run `audit.sh` again | `debug_off PASS` … `# result: OK` (exit 0) |
| 4. Cache refresh | `php artisan config:cache` → verify effective setting → `php artisan config:clear` | `Configuration cached successfully!` → `config('app.debug')` = `false` → `Configuration cache cleared successfully!` |
| 5. Final check | Effective configuration in the running service | `debug_off` **PASS** — restored application passes its checks |

Evidence: `Lab09_05_Drift-FAIL-then-PASS1.png` (steps 1–2), `Lab09_05_Drift-FAIL-then-PASS2.png` (steps 3–5)

---

## 8. Secret handling (instruction #9)

- **Provisioned:** environment files (`.env`, `.env.container`) live outside Git and are provisioned per environment; `APP_KEY` is generated per environment. The committed baseline (`baseline.example`) intentionally contains no secrets.
- **Restricted:** only the lab pair (repository collaborators with push access) and the Docker host operator can read environment/config state; the runtime DB account `container_user` is limited to its own database (Section 5, row 5).
- **Rotated:** regenerating `APP_KEY` or database credentials and restarting the services invalidates old values; environment files are re-provisioned from the private copy, never committed.
- **Revoked:** removing repository/host access plus rotating the affected credentials revokes a departed member's access.
- **Audited:** the audit script checks `app_key_present` as **presence only**; `git status --short` before the Lab 9 commit shows only `submissions/` and `docs/` — no `.env`, keys, tokens, or database exports in the repository.
- **Who can access deployment credentials / configuration state:** the repository collaborators (lab pair) with push rights and shell access on the Docker host — no CI/deployment third-party credentials in use. *[confirm wording with partner]*

---

## 9. Repository and verification summary (instruction #10)

- **Repository:** https://github.com/guraycha03/document-request-system — branch `feature/lab8-lab9`
- **Audit script + baseline:** committed in `9bb7d24` ("Add Lab 8 staging workflow and Lab 9 audit scaffolding"); this report is added by the Lab 9 submission commit.
- **Reviewed commit SHA:** *[record after Phase 6 push — shown by `git log --oneline -3` in `Lab09_06_Git-Commit-and-Push.png` and repeated in the Word document]*
- **Partner review:** the reviewer verified the baseline, both configuration-task runs (755 → 750 → 750), and the drift correction (FAIL → restored PASS). *[reviewer name/date to confirm]*

**Verification paragraph (for the Word report):** The restored application and the corrected configuration passed their respective checks. The baseline audit exits 0 with `# result: OK` (all required checks PASS; `exposed_ports` and `tls_patching_responsibility` remain UNVERIFIED as documented in Section 5). The controlled drift produced the expected `debug_off FAIL` with exit code 1, and after restoring `APP_DEBUG=false` and refreshing the configuration cache the audit again returned `# result: OK`, with the effective `config('app.debug')` verified as `false` in the running service. The permission task is idempotent — run 2 matches run 1 at mode `750`, owned by `laravel`.

---

*Sanitized report: contains no environment variables, credentials, tokens, keys, or database exports, per instruction #10.*
