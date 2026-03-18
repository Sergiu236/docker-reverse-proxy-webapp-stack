#!/bin/bash
# start.sh — Build and start the entire stack
set -e

echo "========================================"
echo "  Building and starting the stack..."
echo "========================================"

# Add webapp.local to /etc/hosts if not already present
if ! grep -q "webapp.local" /etc/hosts; then
    echo "Adding webapp.local to /etc/hosts (requires sudo)..."
    echo "127.0.0.1  webapp.local" | sudo tee -a /etc/hosts > /dev/null
fi

docker compose up --build -d

echo ""
echo "========================================"
echo "  Stack is up!"
echo "  Web app : https://webapp.local:8443"
echo "  phpMyAdmin: https://webapp.local:8443/phpmyadmin/"
echo "  MailHog : https://webapp.local:8443/mailhog/"
echo "  GoAccess: https://webapp.local:8443/logs/"
echo "========================================"
