# Lab 8 Release Notes

## Release

- **Version**: `v1.4.0-lab8-baseline`
- **Date**: `2026-11-30`
- **Commit SHA**: `9bb7d2403fb88bc21e4025ae25979668d77c3ea4`
- **Artifact reference**: `local-docker-image:request-system-containers-app`
- **Artifact digest/checksum**: `local image ID 40ee7b6bee59 (no registry digest for local build)`
- **CI result**: `Automated access tests preserved in repository; staging health=200; APP_DEBUG=false`
- **Staging target**: `Docker Compose - http://127.0.0.1:8080`

## Summary

- Baseline: Lab 4 containerized Laravel document request system.
- Preserves: login, request ownership, validation, administrator-only status updates.
- Changes in this candidate: Added `/health` route, release documentation, approval record, and Lab 9 audit scaffolding.

## Migration plan

- **Schema change required**: No
- **Migration command/procedure**: `docker compose exec app php artisan migrate:status` — all migrations Ran
- **Compatibility note**: No schema change; same database used before and after artifact replacement.
- **Recovery point / backup note**: `db_data` named volume retained; no destructive reset performed.

## Smoke tests

| Test | Expected | Actual | Pass/Fail | Evidence |
| --- | --- | --- | --- | --- |
| Health/revision | `/health` returns 200; running version matches release record | `health=200`; running commit `9bb7d24` | PASS | `Lab8_S08-12_Deployed-Revision.png` |
| Student login | Test student signs in and reaches request page | `login=200` via staging web service | PASS | `Lab8_S08-04_Login-Debug-Migration-HealthRoute.png` |
| Request creation | Student submits `STAGE-LIB-08` HDMI adapter request and reopens it | Pending browser smoke test | PENDING | To be added |
| Admin status update | Admin updates request to allowed status | Pending browser smoke test | PENDING | To be added |
| Student restriction | Student cannot perform admin status change | Pending browser smoke test | PENDING | To be added |

## Rollback criteria

- **Trigger**: Failed request-creation smoke test for `STAGE-LIB-08`.
- **Action**: Redeploy known-good artifact through recorded manual promotion; do not use destructive DB reset.
- **Verification**: Running version restored; smoke tests rerun; same `STAGE-LIB-08` request ID still present.
- **DB recovery note**: Application artifact replacement does not delete `db_data` volume; database recovery requires a separate backup/restore procedure.

## Approval

- **Approver**: Samantha Bianca Germina
- **Decision**: Approved
- **Timestamp**: `2026-11-30` (time not recorded)
- **Workflow run link**: Manual promotion (no instructor approval platform supplied; recorded approval used per Lab 8 #7)
- **Repository / PR link**: [https://github.com/guraycha03/document-request-system/pull/new/feature/lab8-lab9](https://github.com/guraycha03/document-request-system/pull/new/feature/lab8-lab9)
