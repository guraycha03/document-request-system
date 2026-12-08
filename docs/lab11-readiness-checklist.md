# Laboratory 11 — Final Operational Readiness Checklist

**Repository:** C:\Users\Guray_Cha\document-request-system
**Branch:** feature/lab8-lab9
**Candidate commit:** (to be recorded)

## Final operational readiness checklist

| # | Item | Status (PASS / FAIL / UNVERIFIED) | Notes |
|---|---|---|---|
| 1 | Deployment instructions | PASS | Restore to `lab11_restore` copy on `127.0.0.1:8001`; source app keeps `laravel_request_system_db`. |
| 2 | Backup schedule and retention | PASS | Daily automated backup (proposed: 02:00); retain 7 daily backups. Manual `mysqldump --single-transaction --quick` performed for the lab. |
| 3 | Recovery targets | PASS | RPO = 24 hours, RTO = 15 minutes. |
| 4 | Access controls | PASS | Backup via local `root` CLI; restore DB `lab11_restore` isolated; SQL backup kept out of repo; `.env` / keys excluded. |
| 5 | Monitoring and alerts | PASS | From Laboratory 10: structured logging, health endpoints, readiness checker, alerting. |
| 6 | Runbook | PASS | From Laboratory 10: `docs/lab10-incident-runbook.md` + `monitoring/health-check.sh`. |
| 7 | Assigned owners | PASS | Driver: Charisse (backup/restore, report); Reviewer: Samantha (verifies restored app, final approval). |
| 8 | Unresolved risks | UNVERIFIED | Documented; pending post-lab review. |

## Final verification summary

- **Backup:** completed via `mysqldump --single-transaction --quick -u root laravel_request_system_db > lab11_backup.sql`; checksum `e4ef447e...238b0142`.
- **Restore:** completed into empty `lab11_restore`; restored `requests` count = 12 (baseline 11 + `BACKUP-LAB-11` = ID 15).
- **Application tests:** `vendor/bin/phpunit` → OK (12 tests, 80 assertions).
- **Build:** `npm run build` → OK (public/build assets generated).
- **Readiness check:** restored app served on `127.0.0.1:8001` returned HTTP 200 for authenticated dashboard after restore.

## Reviewer sign-off

Reviewer to verify: original database preserved and restored application works. Final decision: **proceed / fix** (to be recorded).
