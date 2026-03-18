#!/bin/bash
# reset.sh — Full teardown including volumes (DESTRUCTIVE — loses all data)
set -e

echo "WARNING: This will destroy all volumes and data."
read -p "Are you sure? (yes/no): " confirm
if [[ "$confirm" != "yes" ]]; then
    echo "Aborted."
    exit 0
fi

docker compose down -v
echo "All containers and volumes removed."
