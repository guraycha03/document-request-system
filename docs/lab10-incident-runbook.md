# Laboratory 10 — Database Outage Incident Runbook

**Service:** `request-web` readiness endpoint (`http://127.0.0.1:8080/health/ready`)
**Driver on duty during the simulation:** Samantha Bianca Germina
**Reviewer on duty during the simulation:** Charisse Guray
**Prepared before the fault was introduced.**

| # | Step | Action | Responsible |
|---|------|--------|-------------|
| 1 | Detection | Checker prints `ALERT` after 2 consecutive readiness failures (HTTP 503/000), or readiness answers non-200 while liveness stays 200 | Reviewer watching the checker output |
| 2 | Triage | Compare `curl -s http://127.0.0.1:8080/health/live` with `.../health/ready`. Liveness 200 + readiness 503 isolates the fault to the database path, not the web or app process | Driver |
| 3 | Containment | Suspend test writes (no new requests, no status changes) so no half-written records appear. Keep the containers running; do not touch the shared `db` data volume | Driver |
| 4 | Evidence preservation | Save the checker output, note the first failed probe timestamp as the incident start, and keep `storage/logs/laravel.log` untouched. No passwords, tokens or personal data may be copied | Reviewer |
| 5 | Communication | Notify the partner immediately with the time, the service name and the observed failure. One notification only; suppress repeats until the condition changes | Driver notifies, reviewer confirms |
| 6 | Recovery | Restore the saved `DB_PORT` value in `.env.container`, run `php artisan config:clear`, recreate the `app` container, then restart `web` so nginx re-resolves the app address | Driver |
| 7 | Verification | Readiness must return HTTP 200, `curl -s .../health/ready` must print `{"status":"ready"}`, and a database-backed query must return records. Re-run the checker: all probes 200, alert state returns to `clear` | Reviewer confirms |
| 8 | Post-recovery | Run the smoke tests (student login, create and reopen `MON-RECOVERY-10`, administrator status update, student restriction) and confirm `MON-LAB-10` is still intact | Reviewer |

**Expected recovery procedure:** the stored `DB_PORT` (3306) is written back, configuration cache is cleared, the application container is recreated with the corrected environment, nginx is restarted to pick up the new address, then steps 7 and 8 are executed in order.

**Escalation:** if readiness does not return to HTTP 200 after step 6, stop, preserve the evidence and re-check the saved port value before repeating any step.
