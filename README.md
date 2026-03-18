# Docker Reverse Proxy Web-App Stack

A fully containerised PHP MVC web application with NGINX reverse proxy,
MySQL master/slave replication, session sharing via Redis, email confirmation
via MailHog, and real-time log analysis via GoAccess.

## Tech Stack

| Component      | Technology              |
|----------------|-------------------------|
| Backend        | PHP 8.2 (Apache)        |
| Database       | MySQL 8.0               |
| Reverse Proxy  | NGINX 1.25              |
| DB Admin       | phpMyAdmin 5.2          |
| Mail (testing) | MailHog                 |
| Log Analyser   | GoAccess                |
| Sessions       | Redis 7                 |
| Orchestration  | Docker Compose          |

## Project Requirements Coverage

| Requirement                          | Implementation                              |
|--------------------------------------|---------------------------------------------|
| One Linux machine                    | WSL2 / Docker Desktop on Windows            |
| Docker & docker-compose              | `docker-compose.yml`                        |
| Web server showing IP + CRUD         | PHP webapp, `ItemController`, items views   |
| Database server                      | MySQL `db-master`                           |
| phpMyAdmin                           | `phpmyadmin` service                        |
| NGINX reverse proxy on port 8080     | `nginx` service, port 8080 → 8443 redirect  |
| 2 web server replicas                | `deploy: replicas: 2` on `webapp`           |
| Master/Slave DB replication          | `db-master` + `db-slave` + `configure-slave.sh` |
| NGINX load balancer + access lists   | `upstream webapp_backend` + `allow`/`deny`  |
| HTTPS on port 8443                   | SSL cert in `nginx/certs/`, TLSv1.2/1.3    |
| Mail server                          | `mailhog` service                           |
| Domain name                          | `webapp.local` via `/etc/hosts`             |
| Web app authentication               | `AuthController` — login/register           |
| Registration email confirmation      | `Mailer` class + MailHog                    |
| Shared sessions between replicas     | Redis session store via `SessionHelper.php` |
| Centralised log analyser             | GoAccess reading NGINX `access.log`         |

## Directory Structure

```
.
├── docker-compose.yml
├── db/
│   ├── master/
│   │   ├── init.sql          # Schema + replication user
│   │   └── my.cnf            # Master replication config
│   └── slave/
│       ├── my.cnf            # Slave replication config
│       └── configure-slave.sh
├── logging/
│   └── goaccess.conf
├── nginx/
│   ├── certs/
│   │   ├── cert.pem
│   │   └── key.pem
│   └── default.conf
├── phpmyadmin/
│   └── config.user.inc.php
├── scripts/
│   ├── start.sh
│   ├── stop.sh
│   ├── reset.sh
│   └── check-replication.sh
└── webapp/
    ├── Dockerfile
    ├── composer.json
    ├── app/
    │   ├── Core/
    │   │   ├── Controller.php
    │   │   ├── Database.php
    │   │   ├── Mailer.php
    │   │   ├── Model.php
    │   │   └── Router.php
    │   ├── Controllers/
    │   │   ├── AuthController.php
    │   │   └── ItemController.php
    │   ├── Models/
    │   │   ├── Item.php
    │   │   └── User.php
    │   ├── helpers/
    │   │   └── SessionHelper.php
    │   └── views/
    │       ├── auth/
    │       │   ├── login.php
    │       │   └── register.php
    │       ├── items/
    │       │   ├── create.php
    │       │   ├── edit.php
    │       │   └── index.php
    │       └── layout/
    │           ├── footer.php
    │           └── header.php
    └── public/
        ├── index.php
        └── .htaccess
```

## Quick Start (WSL2)

```bash
# 1. Enter the project directory
cd docker-reverse-proxy-webapp-stack

# 2. Add domain to hosts file (one time)
echo "127.0.0.1  webapp.local" | sudo tee -a /etc/hosts

# 3. Build and start everything
docker compose up --build -d

# Or use the helper script:
bash scripts/start.sh
```

## Accessing Services

| Service    | URL                                            | Notes                         |
|------------|------------------------------------------------|-------------------------------|
| Web App    | `https://webapp.local:8443`                    | Self-signed cert — click through warning |
| phpMyAdmin | `https://webapp.local:8443/phpmyadmin/`        | Private networks only         |
| MailHog    | `https://webapp.local:8443/mailhog/`           | Catches all outgoing mail     |
| GoAccess   | `https://webapp.local:8443/logs/report.html`   | Real-time log report          |

## Check Replication Status

```bash
bash scripts/check-replication.sh
```

## Environment Variables (webapp)

| Variable        | Default            | Description                  |
|-----------------|--------------------|------------------------------|
| `DB_WRITE_HOST` | `db-master`        | MySQL master host            |
| `DB_READ_HOST`  | `db-slave`         | MySQL slave host             |
| `DB_NAME`       | `appdb`            | Database name                |
| `DB_USER`       | `appuser`          | DB user                      |
| `DB_PASS`       | `apppassword`      | DB password                  |
| `REDIS_HOST`    | `redis`            | Redis host for sessions      |
| `MAIL_HOST`     | `mailhog`          | SMTP host                    |
| `MAIL_PORT`     | `1025`             | SMTP port                    |
| `APP_URL`       | `https://webapp.local:8443` | Base URL for email links |

## Notes

- **HTTPS**: Self-signed cert in `nginx/certs/`. Browsers will warn — click "Advanced → Proceed".
- **Session sharing**: All webapp replicas connect to the same Redis instance for seamless session persistence.
- **Load balancing**: `ip_hash` used for sticky sessions (same client always hits same replica), while different clients are distributed across replicas.
- **Replication**: Slave configures itself automatically on first boot via `configure-slave.sh`.
