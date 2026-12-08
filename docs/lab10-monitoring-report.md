# Laboratory 10 — Monitoring and Incident Response Report

**Project:** document-request-system (Laravel, Docker Compose staging)
**Repository:** https://github.com/guraycha03/document-request-system
**Branch:** `feature/lab8-lab9`
**Report date:** 2026-12-08
**Evidence screenshots:** `C:\Projects\_lab_activities\lab_10` (`Lab10_*.png`) — included in the Word submission, not committed to Git.

**Partner roles:** **Charisse Guray** and **Samantha Bianca Germina**. Charisse drove Phases 1–7 (implemented monitoring); responsibilities were **exchanged before the incident simulation** and Samantha drove Phases 8–12 while Charisse reviewed the evidence.

---

## 1. Starting environment (instruction #1)

| Item | Value | Evidence |
|---|---|---|
| Starting revision | `15c3b304d22b6154c10d9b69a66166bd009f6578` (Lab 9 submission) | `Lab10_01_Starting-Environment.png` |
| Branch | `feature/lab8-lab9` | `Lab10_01_Starting-Environment.png` |
| Framework | Laravel Framework 13.33.0 | `Lab10_01_Starting-Environment.png` |
| Target | `http://127.0.0.1:8080` (`APP_URL` in `.env.container`) | `Lab10_01_Starting-Environment.png` |
| Services | `request-app` (php-fpm), `request-db` (mysql:8.0, healthy), `request-web` (nginx:1.27-alpine) | `Lab10_01_Starting-Environment.png` |

**Environment note (affects how evidence is reproduced):** two Laravel runtimes exist on this workstation.

| Runtime | URL | Database | Used for |
|---|---|---|---|
| Container app (nginx → php-fpm) | `http://127.0.0.1:8080` | `laravel_request_container_db` | All health endpoints, readiness checker, container-side `tinker` |
| Host app (`php artisan serve`) | `http://localhost:8000` | `laravel_request_system_db` (local XAMPP MySQL) | Browser work: creating `MON-*` requests, administrator status changes |

The `MON-LAB-10` and `MON-RECOVERY-10` records therefore appear under the **host** runtime, so their evidence commands use `php artisan tinker` on the host rather than `docker compose exec app php artisan tinker`, which reads the container database and has no `MON-` rows.

---

## 2. Code review — what was added (instructions #4, #6)

```text
git diff --stat
 app/Http/Controllers/DocumentRequestController.php | 19 +++++++++++++++++++
 config/database.php                                |  2 ++
 routes/web.php                                     | 16 ++++++++++++++++
 3 files changed, 37 insertions(+)
```

Evidence: `Lab10_02a_Health-Routes-Diff.png`, `Lab10_02b_Logging-and-Timeout.png`

### 2.1 Liveness and readiness endpoints (`routes/web.php`)

```php
// Laboratory 10 — liveness never touches the database.
Route::get('/health/live', fn () => response()->json(['status' => 'live'], 200));

// Laboratory 10 — readiness proves the database answers a cheap query.
Route::get('/health/ready', function () {
    try {
        DB::select('SELECT 1');

        return response()->json(['status' => 'ready'], 200);
    } catch (\Throwable $e) {
        // Generic status only: never leak exception details or credentials.
        return response()->json(['status' => 'unavailable'], 503);
    }
});
```

- **Liveness** answers "is the PHP/nginx process able to serve a request at all?" and deliberately performs no I/O.
- **Readiness** answers "can this instance actually serve traffic?" by running the cheapest possible database round trip (`SELECT 1`).
- The failure branch returns a **generic** body. Exception text, SQL and credentials never reach the client — verified in Section 6 where the body is only `{"status":"unavailable"}`.

### 2.2 Structured logging (`DocumentRequestController.php`)

Two events, emitted with a stable message key and a JSON context payload:

| Line | Event | Context |
|---|---|---|
| 79 | `request.created` | `request_id`, `record_id`, `outcome` |
| 108 | `request.status_updated` | `request_id`, `record_id`, `outcome` |

A stable key (rather than a prose sentence) makes the log grep-able and machine-parseable:

```text
[2026-12-06 19:27:29] local.INFO: request.created {"request_id":"31f5bf44-…","record_id":14,"outcome":"success"}
[2026-12-06 19:27:53] local.INFO: request.status_updated {"request_id":"4c4e2e65-…","record_id":14,"outcome":"success"}
```

`request_id` correlates the two events for a single business action; `record_id` joins them to the document request. Evidence: `Lab10_03_Request-Log-Evidence.png`.

### 2.3 Fail-fast database timeout (`config/database.php`)

```php
\PDO::ATTR_TIMEOUT => 2,
```

A dead or unreachable database now fails after **2 seconds** instead of defaulting to the OS-level TCP timeout (which can be 20–75 s). This is what keeps the readiness probe inside its 10 s budget and is the reason the outage is reported as a fast `503` rather than a hang.

---

## 3. Authorization check (instruction #5)

The student role must not be able to change a request's status.

| Check | Command | Result | Evidence |
|---|---|---|---|
| Administrator can update status | `DocumentRequestController` status route (administrator session) | Status changed to `approved` for `MON-LAB-10` and `MON-RECOVERY-10` | `Lab10_03_Request-Log-Evidence.png` |
| Student cannot update status | `$s->can('updateStatus', $r)` for the newest record | `student_updateStatus=DENIED` (record 14) | `Lab10_04_Student-Restriction.png`, `Lab10_12_…` |
| Student sees no status controls | Browser: student opens request 14 | No status dropdown rendered | `Lab10_04_Student-Restriction.png` |

Enforced by `app/Policies/DocumentRequestPolicy.php` (`updateStatus`), checked both at the policy layer and in the rendered view.

---

## 4. Incident runbook, written before the fault (instruction #9)

[`docs/lab10-incident-runbook.md`](lab10-incident-runbook.md) was prepared **before** any fault was introduced, so it is a genuine pre-planned procedure rather than a post-hoc narrative.

Eight steps: **Detection → Triage → Containment → Evidence preservation → Communication → Recovery → Verification → Post-recovery**, each with an explicit responsible role.

Two design points worth calling out:

- **Triage** compares liveness with readiness. `live=200` + `ready=503` isolates the fault to the database path and rules out the web server and PHP process — this is exactly the signal the simulation produced (Section 6).
- **Containment** forbids touching the shared `db` data volume, and **Evidence preservation** forbids copying passwords, tokens or personal data into the incident record.

Evidence: `Lab10_06_Runbook.png`

---

## 5. Readiness checker — SLI, SLO and alerting (instructions #7, #8)

[`monitoring/health-check.sh`](../monitoring/health-check.sh)

### 5.1 Contract

```text
Usage: bash monitoring/health-check.sh [count] [interval_seconds] [url]
Defaults: count=20  interval=5s  url=http://127.0.0.1:8080/health/ready
```

| Constant | Value | Meaning |
|---|---|---|
| `TIMEOUT` | 10 s | Budget for a single probe |
| `SLO_PCT` | 95 | **Availability SLI:** ≥ 95 % of probes must be HTTP 200 |
| `SLO_MS` | 5000 | **Latency SLI:** ≤ 5000 ms for ≥ 95 % of successful probes |
| `ALERT_AFTER` | 2 | Consecutive failures required before notifying |
| `SERVICE` | `request-web /health/ready` | Named in every alert line |
| `RESPONDER` | `Charisse Guray (driver)` | Named in every alert line |
| `STATE_FILE` | `${TMPDIR:-/tmp}/lab10-alert.state` | Survives between runs |

A **warm-up request** is sent before the measured probes and excluded from the results — the first request after idle pays a Windows bind-mount cold-start cost that would otherwise be recorded as a false slow probe.

### 5.2 Per-probe output

```text
2026-12-08 01:34:21 ALERT     service=request-web /health/ready failure=HTTP 503 (application error) 2 consecutive failures responder=Charisse Guray (driver)
2026-12-08 01:34:21 probe=02 HTTP=503 time=1350ms application error
```

curl failures are translated into human-readable reasons: exit 28 → `timeout after 10s`, exit 7 → `connection refused`, exit 6 → `could not resolve host`; a non-200 response is reported as `application error`. `000` is recorded as the status when curl itself fails.

### 5.3 Alert lifecycle

| Condition | Output | Effect |
|---|---|---|
| 2 consecutive failures, no state file | `ALERT … 2 consecutive failures responder=…` | State file written, `ALERT STATE: ALERTING` |
| 2 consecutive failures, state file already present | `SUPPRESSED … already alerted, no duplicate sent` | No duplicate notification; state untouched |
| First successful probe while state file exists | `RESOLVED … readiness restored (HTTP 200)` | State file removed, `ALERT STATE: clear` |

The state file is what makes suppression work **across runs**, not just within one — this is what the two-run outage test in Section 6.3 proves.

### 5.4 Summary block

```text
RESULT probes=20 ok=0 bad=20 success=0% availability-SLO>=95%: BREACHED
LATENCY avg=0ms max=0ms within 5000ms=0% latency-SLO>=95%: BREACHED
ALERT STATE: ALERTING
```

---

## 6. Incident simulation and results (instructions #10–#11)

**Fault injected:** `.env.container` changed from `DB_PORT=3306` to `DB_PORT=3399`, then `php artisan config:clear`, `docker compose up -d --force-recreate app`, and `docker compose restart web`.

`web` is restarted because **nginx resolves the `app` address once at startup** — recreating the app container alone would leave nginx pointing at a stale address.

### 6.1 Liveness vs readiness during the outage (Phase 9)

| Endpoint | Expected | Observed | Evidence |
|---|---|---|---|
| `GET /health/live` | `HTTP/1.1 200 OK` + `{"status":"live"}` | ✅ `HTTP/1.1 200 OK` + `{"status":"live"}` | `Lab10_09_Live-vs-Ready-Outage.png` |
| `GET /health/ready` | `HTTP/1.1 503 Service Unavailable` + `{"status":"unavailable"}` | ✅ `HTTP/1.1 503 Service Unavailable` + `{"status":"unavailable"}` | `Lab10_09_Live-vs-Ready-Outage.png` |

**This is the core result of the lab:** the process is alive, the instance is not ready. The 503 body contains no exception text, SQL or credentials.

### 6.2 Checker during the outage — run 1 (Phase 10a)

| Metric | Expected | Observed |
|---|---|---|
| Probes | 20 × `HTTP=503` | ✅ 20 × `HTTP=503` |
| Alert | `ALERT` on probe 2 | ✅ `2026-12-08 01:34:21 ALERT … 2 consecutive failures responder=Charisse Guray (driver)` |
| Availability SLO | `success=0% … BREACHED` | ✅ `success=0% availability-SLO>=95%: BREACHED` |
| Latency SLO | `BREACHED` | ✅ `within 5000ms=0% latency-SLO>=95%: BREACHED` |
| Alert state | `ALERTING` | ✅ `ALERT STATE: ALERTING` |

Evidence: `Lab10_10a_Checker-Outage-Run1.png`

### 6.3 Checker during the outage — run 2, suppression (Phase 10b)

| Metric | Expected | Observed |
|---|---|---|
| Probes | 20 × `HTTP=503` | ✅ 20 × `HTTP=503` |
| Notification | **No second `ALERT`** — one `SUPPRESSED` line | ✅ `2026-12-08 01:38:03 SUPPRESSED … already alerted, no duplicate sent` |
| Availability SLO | `success=0% … BREACHED` | ✅ `success=0% … BREACHED` |
| Alert state | `ALERTING` (still open) | ✅ `ALERT STATE: ALERTING` |

**Only one notification was sent for a single ongoing outage**, across two separate 100-second runs.

Evidence: `Lab10_10b_Checker-Outage-Run2.png`

### 6.4 Baseline for comparison (Phase 7)

| Metric | Observed |
|---|---|
| Probes | 20 × `HTTP=200` |
| Availability | `success=100% availability-SLO>=95%: MET` |
| Latency | `avg=538ms max=3220ms within 5000ms=100% latency-SLO>=95%: MET` |
| Alert state | `ALERT STATE: clear` |

Evidence: `Lab10_07_Checker-Baseline.png`

### 6.5 Recovery (Phase 11)

`.env.container` restored to `DB_PORT=3306`, then `config:clear` → `--force-recreate app` → `restart web`.

| Check | Observed |
|---|---|
| `findstr "DB_PORT" .env.container` | `DB_PORT=3306` |
| `curl -s http://127.0.0.1:8080/health/ready` | `{"status":"ready"}` |
| `requests_in_db` (container) | `requests_in_db=4` |
| Checker (3 probes / 2 s) | `RESOLVED … readiness restored (HTTP 200)` then 3 × `HTTP=200` |
| Summary | `success=100% availability-SLO>=95%: MET`, `ALERT STATE: clear` |

Evidence: `Lab10_11_Recovery-Verified.png`

**Full alert lifecycle observed end to end:** `clear` → `ALERT` → `SUPPRESSED` → `ALERTING` → `RESOLVED` → `clear`.

---

## 7. Post-recovery smoke tests (instruction #12)

| # | Test | Result | Evidence |
|---|---|---|---|
| 1 | Student creates request with purpose `MON-RECOVERY-10 post-recovery smoke test`, submits, re-opens it | Record **14** created and readable | `Lab10_12_Post-Recovery-Smoke-Tests.png` |
| 2 | Administrator changes its status | `record_id=14` … `approved`; `request.created` + `request.status_updated` logged | same |
| 3 | Student has no status controls | `record_id=14` / `student_updateStatus=DENIED` | same |
| 4 | Pre-recovery record intact | `13 | Certificate of Scholarship | approved | MON-LAB-10 monitoring test` | same |
| 5 | Structured log events present | 4 events for records 13 and 14 | same |

```text
13 | Certificate of Scholarship | approved | MON-LAB-10 monitoring test
14 | Certificate of Registration | approved | MON-RECOVERY-10 post-recovery smoke test
[2026-12-06 17:35:28] local.INFO: request.created       {"request_id":"6e0f062a-…","record_id":13,"outcome":"success"}
[2026-12-06 17:36:48] local.INFO: request.status_updated {"request_id":"85385d32-…","record_id":13,"outcome":"success"}
[2026-12-06 19:27:29] local.INFO: request.created       {"request_id":"31f5bf44-…","record_id":14,"outcome":"success"}
[2026-12-06 19:27:53] local.INFO: request.status_updated {"request_id":"4c4e2e65-…","record_id":14,"outcome":"success"}
record_id=14
student_updateStatus=DENIED
```

No data was lost across the outage: the pre-fault record (13) and the post-recovery record (14) are both present and both `approved`.

---

## 8. Finding — session storage must not use the database

**Observed:** with `SESSION_DRIVER=database`, *both* `/health/live` and `/health/ready` returned `HTTP 500` during the outage instead of `200` / `503`.

**Cause:** Laravel's `web` middleware group runs `StartSession` **before** the route callback. A database-backed session issues `select * from sessions where id = …` on every request, so a dead database kills the request in middleware and the route's own `try/catch` is never reached. The liveness endpoint — which itself performs no database I/O — failed for a reason entirely unrelated to its own code.

```text
local.ERROR: SQLSTATE[HY000] [2002] Connection refused
(Connection: mysql, Host: db, Port: 3399, Database: laravel_request_container_db,
 SQL: select * from `sessions` where `id` = …)
```

**Resolution:** `SESSION_DRIVER=file` added to `.env.container` (git-ignored, container-scoped). Sessions no longer touch the database, so liveness is a truthful "is the process up" signal and readiness is the only endpoint that reports the database outage — which is the distinction this lab exists to demonstrate.

**Rule for this project:** any endpoint used as a liveness probe must be free of database-backed middleware, and the probe must be verified *during* an outage, not only while healthy.

---

## 9. Evidence summary

| Phase | Screenshot | Status |
|---|---|---|
| 1 Starting environment | `Lab10_01_Starting-Environment.png` | ✅ |
| 2a Health routes diff | `Lab10_02a_Health-Routes-Diff.png` | ✅ |
| 2b Logging and timeout | `Lab10_02b_Logging-and-Timeout.png` | ✅ |
| 3 Request log evidence | `Lab10_03_Request-Log-Evidence.png` | ✅ |
| 4 Student restriction | `Lab10_04_Student-Restriction.png` | ✅ |
| 5 Health endpoints | `Lab10_05_Health-Endpoints.png` | ✅ |
| 6 Incident runbook | `Lab10_06_Runbook.png` | ✅ |
| 7 Checker baseline | `Lab10_07_Checker-Baseline.png` | ✅ |
| 8 Incident setup | `Lab10_08_Incident-Setup.png` | ✅ |
| 9 Liveness vs readiness | `Lab10_09_Live-vs-Ready-Outage.png` | ✅ |
| 10a Outage run 1 (ALERT) | `Lab10_10a_Checker-Outage-Run1.png` | ✅ |
| 10b Outage run 2 (SUPPRESSED) | `Lab10_10b_Checker-Outage-Run2.png` | ✅ |
| 11 Recovery verified | `Lab10_11_Recovery-Verified.png` | ✅ |
| 12 Post-recovery smoke tests | `Lab10_12_Post-Recovery-Smoke-Tests.png` | ✅ |
| 13 Git commit and push | `Lab10_13_Git-Commit-Push.png` | taken at Phase 13 |

---

## 10. Repository summary (instruction #13)

- **Repository:** https://github.com/guraycha03/document-request-system — branch `feature/lab8-lab9`
- **Starting revision:** `15c3b304d22b6154c10d9b69a66166bd009f6578`
- **Files added by this laboratory:**

  | File | Purpose |
  |---|---|
  | `routes/web.php` | `/health`, `/health/live`, `/health/ready` |
  | `app/Http/Controllers/DocumentRequestController.php` | `request.created`, `request.status_updated` structured events |
  | `config/database.php` | 2 s `PDO::ATTR_TIMEOUT` fail-fast |
  | `monitoring/health-check.sh` | Readiness checker, SLI/SLO evaluation, alerting with suppression |
  | `docs/lab10-incident-runbook.md` | Pre-planned incident procedure |
  | `docs/lab10-monitoring-report.md` | This report |
  | `docs/project-backlog.md` | Prioritised follow-up work |

- **Deliberately excluded from the commit:** `.env*`, `storage/logs/`, `.alert.state` — environment files, log data and transient alert state are not source artefacts and remain git-ignored.

**Verification paragraph (for the Word report):** The monitoring instrumentation was reviewed before execution and then exercised against a controlled database outage. Liveness returned `200 {"status":"live"}` while readiness returned `503 {"status":"unavailable"}` during the fault, confirming that the two probes answer different questions and that no exception detail leaked to the client. The readiness checker evaluated both SLOs correctly: baseline 20/20 HTTP 200 with availability and latency `MET`; during the outage 20/20 HTTP 503 with both SLOs `BREACHED`. Exactly one notification was raised — `ALERT` on the first run's second consecutive failure and `SUPPRESSED` on the second run — demonstrating that a single ongoing outage produces a single notification. After restoring `DB_PORT=3306`, recreating the application container and restarting nginx, readiness returned `{"status":"ready"}`, the checker printed `RESOLVED` and returned to `ALERT STATE: clear`, and the post-recovery smoke tests confirmed record 13 unchanged, record 14 created and approved, four structured log events recorded, and the student role denied `updateStatus`.

---

*Sanitized report: contains no environment variables, credentials, tokens, keys, or database exports, per instruction #13.*
