#!/usr/bin/env bash
# Laboratory 10 - readiness checker.
# Probes a URL N times at a fixed interval, records timestamp / HTTP status /
# response time / failure reason for every probe, compares the run against the
# SLI-SLO, and raises ONE alert after two consecutive failures. Duplicate
# notifications are suppressed until the condition changes.
#
# Usage: bash monitoring/health-check.sh [count] [interval_seconds] [url]

set -u

COUNT="${1:-20}"
INTERVAL="${2:-5}"
URL="${3:-http://127.0.0.1:8080/health/ready}"
TIMEOUT=10                   # seconds allowed per probe
SLO_PCT=95                   # SLI: >=95% of probes must be HTTP 200
SLO_MS=5000                  # SLI: <=5000ms for >=95% of successful probes
ALERT_AFTER=2                # consecutive failures before notifying
SERVICE="request-web /health/ready"
RESPONDER="Charisse Guray (driver)"

# Survives between runs so an ongoing outage is not re-notified.
STATE_FILE="${TMPDIR:-/tmp}/lab10-alert.state"

total=0; ok=0; bad=0; slow=0; sum=0; max=0
consec=0; alerted=0; noticed=0
[ -f "$STATE_FILE" ] && alerted=1

echo "=== Lab 10 readiness checker ==="
echo "target=$URL count=$COUNT interval=${INTERVAL}s timeout=${TIMEOUT}s SLO=>=${SLO_PCT}% ok, <=${SLO_MS}ms"

# Warm-up request: the first hit after idle pays the Windows bind-mount
# cold-start cost, which would otherwise show up as a false timeout.
curl --max-time "$TIMEOUT" -s -o /dev/null "$URL" 2>/dev/null
echo "warm-up request sent (not counted)"

i=1
while [ "$i" -le "$COUNT" ]; do
    ts=$(date '+%Y-%m-%d %H:%M:%S')
    out=$(curl --max-time "$TIMEOUT" -s -o /dev/null -w '%{http_code} %{time_total}' "$URL" 2>/dev/null)
    rc=$?
    code=$(printf '%s' "$out" | cut -d' ' -f1)
    secs=$(printf '%s' "$out" | cut -d' ' -f2)
    ms=$(awk "BEGIN { printf \"%d\", (${secs:-0} * 1000) }")
    note="ok"

    if [ "$rc" -ne 0 ]; then
        code="000"
        case "$rc" in
            28) note="timeout after ${TIMEOUT}s" ;;
            7)  note="connection refused" ;;
            6)  note="could not resolve host" ;;
            *)  note="curl error $rc" ;;
        esac
        ms=0
    elif [ "$code" != "200" ]; then
        note="application error"
    fi

    total=$((total + 1))
    if [ "$code" = "200" ] && [ "$rc" -eq 0 ]; then
        ok=$((ok + 1)); consec=0; noticed=0
        sum=$((sum + ms)); [ "$ms" -gt "$max" ] && max=$ms
        [ "$ms" -gt "$SLO_MS" ] && slow=$((slow + 1))
        if [ "$alerted" -eq 1 ]; then
            echo "$ts RESOLVED  service=$SERVICE readiness restored (HTTP 200)"
            alerted=0; rm -f "$STATE_FILE"
        fi
    else
        bad=$((bad + 1)); consec=$((consec + 1))
        if [ "$consec" -eq "$ALERT_AFTER" ]; then
            if [ "$alerted" -eq 0 ]; then
                echo "$ts ALERT     service=$SERVICE failure=HTTP $code ($note) $consec consecutive failures responder=$RESPONDER"
                alerted=1; noticed=1; echo "$ts" > "$STATE_FILE"
            elif [ "$noticed" -eq 0 ]; then
                echo "$ts SUPPRESSED service=$SERVICE failure=HTTP $code ($note) - already alerted, no duplicate sent"
                noticed=1
            fi
        fi
    fi

    printf '%s probe=%02d HTTP=%s time=%sms %s\n' "$ts" "$i" "$code" "$ms" "$note"
    i=$((i + 1))
    [ "$i" -le "$COUNT" ] && sleep "$INTERVAL"
done

if [ "$total" -gt 0 ]; then pct=$((ok * 100 / total)); else pct=0; fi
if [ "$ok" -gt 0 ]; then lat=$(( (ok - slow) * 100 / ok )); avg=$((sum / ok)); else lat=0; avg=0; fi
[ "$pct" -ge "$SLO_PCT" ] && av="MET" || av="BREACHED"
[ "$lat" -ge "$SLO_PCT" ] && lv="MET" || lv="BREACHED"

echo "RESULT probes=$total ok=$ok bad=$bad success=${pct}% availability-SLO>=${SLO_PCT}%: $av"
echo "LATENCY avg=${avg}ms max=${max}ms within ${SLO_MS}ms=${lat}% latency-SLO>=${SLO_PCT}%: $lv"
echo "ALERT STATE: $([ "$alerted" -eq 1 ] && echo 'ALERTING' || echo 'clear')"
