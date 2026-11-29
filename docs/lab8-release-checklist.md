# Lab 8 Release Checklist (Template)

> Fill this in before requesting staging approval. Keep secrets/private records out of screenshots and commits.

## Release identity
- [ ] **Candidate version**: `v1.4.0-lab8-baseline` (replace if different)
- [ ] **Starting commit SHA**: `10b168f04c0d653429f2f7115a108f749c19e20b`
- [ ] **Target release commit SHA**: ____________________
- [ ] **Artifact reference / image tag / package**: ____________________
- [ ] **Artifact digest or checksum**: ____________________
- [ ] **CI/workflow run result**: ____________________
- [ ] **Workflow name**: `Lab 8 Staging Release` (or actual name)
- [ ] **Staging target**: `Docker Compose local staging - http://127.0.0.1:8080` (or actual target)
- [ ] **Known-good release / rollback target**: ____________________

## Change summary
- [ ] Summary of changes included in this release:
  - ____________________
  - ____________________
- [ ] No login/ownership/validation/admin-only status behavior removed.

## Migration & data safety
- [ ] `php artisan migrate:status` checked in approved service context.
- [ ] Schema change required? `Yes / No`
- [ ] If yes, staging recovery point confirmed: ____________________
- [ ] If yes, migration compatible with known-good application: ____________________
- [ ] `migrate:fresh` / destructive reset NOT used.

## Runtime/config checks
- [ ] `APP_DEBUG=false` in staging runtime (approved runtime procedure).
- [ ] Existing `APP_KEY` retained across releases.
- [ ] Staging uses supplied/approved web service (not `php artisan serve`).
- [ ] DB/service credentials not exposed in evidence.

## Smoke tests (fictional data only)
- [ ] Health/revision: `/up` passes and running version matches release record.
- [ ] Student login: test student signs in and reaches request page.
- [ ] Request creation: student submits HDMI adapter request labeled `STAGE-LIB-08` and reopens saved record.
- [ ] Admin status update: test admin updates request to allowed status.
- [ ] Student restriction: student cannot perform admin status change.

## Approval & rollback
- [ ] Approver: ____________________
- [ ] Approval decision/time/workflow link: ____________________
- [ ] Rollback trigger: `Failed request-creation smoke test for STAGE-LIB-08` (or actual trigger)
- [ ] Rollback target artifact/version: ____________________
- [ ] Post-rollback verification planned: rerun smoke tests, confirm same `STAGE-LIB-08` request ID present.

## Sign-off
- Driver: ____________________
- Reviewer: ____________________
- Date: ____________________
