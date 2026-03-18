#!/bin/bash
# stop.sh — Stop and remove all containers (keeps volumes)
set -e

echo "Stopping the stack..."
docker compose down
echo "Done."
