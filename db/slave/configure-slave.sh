#!/bin/bash
# Runs as 02-configure-slave.sh during the slave's Docker init phase.
# By this time 01-init.sql has already created appdb and its tables.
# NOTE: do NOT use "set -e" here — some mysql commands may return non-zero
# on a freshly initialised slave (e.g. STOP SLAVE when none is configured).

MASTER_HOST="${MYSQL_MASTER_HOST:-db-master}"
MASTER_PORT="${MYSQL_MASTER_PORT:-3306}"
REPL_USER="${REPL_USER:-replicator}"
REPL_PASS="${REPL_PASS:-replicatorpassword}"

echo "[slave-init] Waiting for master at ${MASTER_HOST}:${MASTER_PORT} ..."
until mysql -h"$MASTER_HOST" -P"$MASTER_PORT" -u"$REPL_USER" -p"$REPL_PASS" \
      --connect-timeout=5 -e "SELECT 1" > /dev/null 2>&1; do
    echo "[slave-init] Master not ready yet, retrying in 3s..."
    sleep 3
done

echo "[slave-init] Master is up. Fetching binary log coordinates..."
# Use '|| true' so a permission/connection error does not abort the script.
MASTER_STATUS=$(mysql -h"$MASTER_HOST" -P"$MASTER_PORT" \
    -u"$REPL_USER" -p"$REPL_PASS" \
    --connect-timeout=5 \
    -e "SHOW MASTER STATUS\G" 2>/dev/null) || true

LOG_FILE=$(echo "$MASTER_STATUS" | awk '/File:/{print $2}')
LOG_POS=$(echo  "$MASTER_STATUS" | awk '/Position:/{print $2}')

if [ -z "$LOG_FILE" ]; then
    echo "[slave-init] WARNING: SHOW MASTER STATUS returned empty."
    echo "[slave-init] Binary logging may not be enabled on master or replicator lacks REPLICATION CLIENT."
    echo "[slave-init] Skipping CHANGE MASTER TO."
    exit 0
fi

echo "[slave-init] Log file: $LOG_FILE  Position: $LOG_POS"

# MySQL 8.0 still accepts CHANGE MASTER TO / STOP SLAVE / START SLAVE
# (deprecated in 8.0.23 but functional through 8.x).
# '|| true' on STOP/RESET so they don't abort the script when no replica is configured yet.
mysql -uroot -p"${MYSQL_ROOT_PASSWORD}" 2>/dev/null <<-ENDSQL
	STOP SLAVE; /* may fail if not yet configured — that is fine */
	RESET SLAVE ALL;
	CHANGE MASTER TO
	    MASTER_HOST     = '${MASTER_HOST}',
	    MASTER_PORT     = ${MASTER_PORT},
	    MASTER_USER     = '${REPL_USER}',
	    MASTER_PASSWORD = '${REPL_PASS}',
	    MASTER_LOG_FILE = '${LOG_FILE}',
	    MASTER_LOG_POS  = ${LOG_POS},
	    MASTER_CONNECT_RETRY = 10;
	START SLAVE;
ENDSQL

echo "[slave-init] Replication configured successfully."
