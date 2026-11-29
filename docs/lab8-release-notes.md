# Lab 8 Release Notes (Template)

## Release
- **Version**: `v1.4.0-lab8-baseline`
- **Date**: ____________________
- **Commit SHA**: ____________________
- **Artifact reference**: ____________________
- **Artifact digest/checksum**: ____________________
- **CI result**: ____________________
- **Staging target**: ____________________

## Summary
Briefly describe what this release contains.

- Baseline: Lab 4 containerized Laravel document request system.
- Preserves: login, request ownership, validation, administrator-only status updates.
- Changes in this candidate: ____________________

## Migration plan
- **Schema change required**: No / Yes
- **Migration command/procedure**: `docker compose exec app php artisan migrate:status` (and `migrate` only if approved)
- **Compatibility note**: ____________________
- **Recovery point / backup note**: ____________________

## Smoke tests
| Test | Expected | Actual | Pass/Fail | Evidence |
|---|---|---|---|---|
| Health/revision | `/up` returns healthy; running version matches release | | | |
| Student login | Test student signs in and reaches request page | | | |
| Request creation | Student submits `STAGE-LIB-08` HDMI adapter request and reopens it | | | |
| Admin status update | Admin updates request to allowed status | | | |
| Student restriction | Student cannot perform admin status change | | | |

## Rollback criteria
- **Trigger**: Failed request-creation smoke test (or specify actual trigger).
- **Action**: Redeploy known-good artifact through supplied workflow; do not use destructive DB reset.
- **Verification**: Running version restored; smoke tests rerun; same `STAGE-LIB-08` request ID still present.
- **DB recovery note**: Application artifact replacement does not delete `db_data` volume; database recovery requires separate backup/restore procedure.

## Approval
- **Approver**: ____________________
- **Decision**: Approved / Rejected
- **Timestamp**: ____________________
- **Workflow run link**: ____________________
