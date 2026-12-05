#!/bin/sh
# Lab 9 configuration audit script (simulation/skeleton).
# Compares effective Laravel/runtime settings against a nonsecret baseline.
# Output format: <check_name>  PASS|FAIL|UNVERIFIED
# Exit nonzero if any required check FAILs.

set -eu

BASELINE_FILE="${1:-config-audit/baseline.example}"
FAILURES=0

status() {
  check_name="$1"
  result="$2" # PASS|FAIL|UNVERIFIED
  required="$3" # required|optional
  printf '%s  %s\n' "$check_name" "$result"
  if [ "$required" = "required" ] && [ "$result" = "FAIL" ]; then
    FAILURES=$((FAILURES + 1))
  fi
}

baseline_get() {
  key="$1"
  # Read KEY=VALUE from baseline, ignore comments/blank lines.
  if [ ! -f "$BASELINE_FILE" ]; then
    echo ""
    return 0
  fi
  grep -E "^${key}=" "$BASELINE_FILE" | tail -n 1 | cut -d '=' -f2- | tr -d '\r'
}

php_artisan() {
  # Run artisan in app context. Suppress noisy stderr in normal output.
  php artisan "$@" 2>/dev/null
}

echo "# Config audit"
echo "# baseline: $BASELINE_FILE"
echo "# date: $(date -u '+%Y-%m-%dT%H:%M:%SZ' 2>/dev/null || echo unknown)"

# --- debug_off (required) ---
EXPECTED_DEBUG="$(baseline_get APP_DEBUG)"
EFFECTIVE_DEBUG="$(php artisan tinker --execute="echo config('app.debug') ? 'true' : 'false';" 2>/dev/null | tr -d '\r' | tail -n 1)"
if [ -z "$EFFECTIVE_DEBUG" ]; then
  status "debug_off" "UNVERIFIED" "required"
elif [ "$EFFECTIVE_DEBUG" = "false" ] && [ "$EXPECTED_DEBUG" = "false" ]; then
  status "debug_off" "PASS" "required"
elif [ "$EFFECTIVE_DEBUG" = "false" ]; then
  status "debug_off" "PASS" "required"
else
  status "debug_off" "FAIL" "required"
fi

# --- app_key_present (required, presence only) ---
APP_KEY_PRESENT="$(php artisan tinker --execute="echo config('app.key') ? 'present' : 'missing';" 2>/dev/null | tr -d '\r' | tail -n 1)"
if [ "$APP_KEY_PRESENT" = "present" ]; then
  status "app_key_present" "PASS" "required"
elif [ "$APP_KEY_PRESENT" = "missing" ]; then
  status "app_key_present" "FAIL" "required"
else
  status "app_key_present" "UNVERIFIED" "required"
fi

# --- database_access_scope (required, best-effort) ---
EXPECTED_DB_HOST="$(baseline_get DB_HOST)"
EXPECTED_DB_PRIVATE="$(baseline_get DB_HOST_EXPECTED_PRIVATE)"
EFFECTIVE_DB_HOST="$(php artisan tinker --execute="echo config('database.connections.'.config('database.default').'.host');" 2>/dev/null | tr -d '\r' | tail -n 1)"
if [ -z "$EFFECTIVE_DB_HOST" ]; then
  status "database_access_scope" "UNVERIFIED" "required"
elif [ "$EXPECTED_DB_PRIVATE" = "true" ]; then
  # Private scope expectation: DB host should be internal service name or private/loopback address.
  case "$EFFECTIVE_DB_HOST" in
    db|localhost|127.*|10.*|172.16.*|172.17.*|172.18.*|172.19.*|172.2*|172.30.*|172.31.*|192.168.*)
      if [ -n "$EXPECTED_DB_HOST" ] && [ "$EFFECTIVE_DB_HOST" != "$EXPECTED_DB_HOST" ]; then
        status "database_access_scope" "UNVERIFIED" "required"
      else
        status "database_access_scope" "PASS" "required"
      fi
      ;;
    *)
      status "database_access_scope" "FAIL" "required"
      ;;
  esac
else
  status "database_access_scope" "UNVERIFIED" "required"
fi

# --- document_root (optional/best-effort) ---
EXPECTED_DOCROOT="$(baseline_get EXPECTED_DOCUMENT_ROOT)"
if [ -n "$EXPECTED_DOCROOT" ] && [ -d "$EXPECTED_DOCROOT" ]; then
  status "document_root" "PASS" "optional"
elif [ -n "$EXPECTED_DOCROOT" ]; then
  status "document_root" "UNVERIFIED" "optional"
else
  status "document_root" "UNVERIFIED" "optional"
fi

# --- writable_paths (required) ---
WRITABLE_PATHS="$(baseline_get WRITABLE_PATHS)"
WRITABLE_OK=true
WRITABLE_VERIFIED=false
if [ -n "$WRITABLE_PATHS" ]; then
  OLD_IFS="$IFS"
  IFS=','
  for p in $WRITABLE_PATHS; do
    IFS="$OLD_IFS"
    p_trim="$(echo "$p" | tr -d '\r' | sed 's/^ *//;s/ *$//')"
    [ -z "$p_trim" ] && continue
    WRITABLE_VERIFIED=true
    if [ ! -w "$p_trim" ]; then
      WRITABLE_OK=false
    fi
  done
  IFS="$OLD_IFS"
fi
if [ "$WRITABLE_VERIFIED" = "true" ] && [ "$WRITABLE_OK" = "true" ]; then
  status "writable_paths" "PASS" "required"
elif [ "$WRITABLE_VERIFIED" = "true" ]; then
  status "writable_paths" "FAIL" "required"
else
  status "writable_paths" "UNVERIFIED" "required"
fi

# --- service_identity (optional/best-effort) ---
EXPECTED_USER="$(baseline_get EXPECTED_SERVICE_USER)"
CURRENT_USER="$(id -un 2>/dev/null || echo unknown)"
if [ -n "$EXPECTED_USER" ] && [ "$CURRENT_USER" = "$EXPECTED_USER" ]; then
  status "service_identity" "PASS" "optional"
elif [ -n "$EXPECTED_USER" ]; then
  status "service_identity" "UNVERIFIED" "optional"
else
  status "service_identity" "UNVERIFIED" "optional"
fi

# --- exposed_ports (optional; requires runtime evidence) ---
status "exposed_ports" "UNVERIFIED" "optional"

# --- tls_patching (documentation-only check) ---
status "tls_patching_responsibility" "UNVERIFIED" "optional"

if [ "$FAILURES" -gt 0 ]; then
  echo "# result: FAIL ($FAILURES required check(s) failed)"
  exit 1
fi

echo "# result: OK"
exit 0
