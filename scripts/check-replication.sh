#!/bin/bash
# check-replication.sh — Show master/slave replication status
set -e

echo "=== MASTER STATUS ==="
docker compose exec db-master mysql -uroot -prootpassword -e "SHOW MASTER STATUS\G"

echo ""
echo "=== SLAVE STATUS ==="
docker compose exec db-slave mysql -uroot -prootpassword -e "SHOW SLAVE STATUS\G"
