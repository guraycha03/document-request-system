# Lab 8 & 9 Evidence Log

Use this to track every screenshot/log you capture. Keep evidence sanitized (no real secrets, no private DB exports, no `.env` values).

## Pre-flight
- [ ] **0A** - Terminal: branch, starting commit, Laravel version, Docker/Compose versions
- [ ] **0B** - `docker compose ps` or note Docker/staging state

## Lab 8 - Controlled staging release
- [ ] **8.1** - Starting environment record (commit, known-good release, staging target, workflow name)
- [ ] **8.2** - Release checklist + release notes draft (version, SHA, artifact digest/checksum, CI result, migration plan, approver, smoke tests, rollback criteria)
- [ ] **8.3** - Staging runtime config evidence: `APP_DEBUG=false`, `APP_KEY` retained, staging web service (not `php artisan serve`)
- [ ] **8.4** - Workflow run showing pending approval gate
- [ ] **8.5** - Approval evidence: approver, decision, timestamp, workflow run link
- [ ] **8.6** - `php artisan migrate:status` in approved service context; migration decision recorded
- [ ] **8.7** - Running revision matches approved artifact / release record
- [ ] **8.8** - Smoke test: health/revision (`/up`) passes
- [ ] **8.9** - Smoke test: student login reaches request page
- [ ] **8.10** - Smoke test: student submits `STAGE-LIB-08` HDMI adapter request and reopens saved record (capture request ID)
- [ ] **8.11** - Smoke test: admin updates `STAGE-LIB-08` to allowed status
- [ ] **8.12** - Smoke test: student cannot perform admin status change
- [ ] **8.13** - Faulty artifact deployed (with instructor/self approval) and failing smoke test recorded; rollback decision time
- [ ] **8.14** - Known-good artifact redeployed through workflow; restored version confirmed
- [ ] **8.15** - Smoke tests rerun after rollback; same `STAGE-LIB-08` request ID still present
- [ ] **8.16** - DB persistence explanation / recovery note (volume persists; DB recovery separate)

## Lab 9 - Audit and automate secure configuration
- [ ] **9.1** - Starting environment: recovered Lab 8 revision, target, Laravel version, partner roles
- [ ] **9.2** - `config-audit/baseline.example` (nonsecret) created/reviewed
- [ ] **9.3** - Audit script run showing PASS/FAIL/UNVERIFIED output
- [ ] **9.4** - Document root check: web server serves `public/`
- [ ] **9.5** - Writable paths: `storage/` and `bootstrap/cache/` approved permissions/service account
- [ ] **9.6** - Service privileges/DB access: restricted identity, MySQL private-only, runtime DB account least privilege
- [ ] **9.7** - Firewall/services: approved exposed ports; unnecessary services identified
- [ ] **9.8** - TLS/patching: cert hostname/expiry for approved HTTPS endpoint; who handles renewal/firewall/patches
- [ ] **9.9** - Idempotent config task run 1 (before/after `stat` or equivalent)
- [ ] **9.10** - Idempotent config task run 2 (same result as run 1)
- [ ] **9.11** - Baseline audit with debug PASS
- [ ] **9.12** - Controlled drift: enable debug on disposable clone/test fixture, refresh config/cache as required, audit shows expected FAIL
- [ ] **9.13** - Restore `APP_DEBUG=false`, refresh, audit shows PASS
- [ ] **9.14** - Secret handling/provisioning/rotation/revocation/audit notes (sanitized)
- [ ] **9.15** - Reviewer verification: baseline, two task runs, drift correction; reviewed commit SHA / PR link

## Final submission packaging
- [ ] Lab 8 placed first in combined Word report
- [ ] Lab 9 placed after Lab 8
- [ ] File name: `Surname1_FirstName1_Surname2_FirstName2_Lab8and9.docx`
- [ ] All screenshots numbered and sanitized; no credentials/private records
