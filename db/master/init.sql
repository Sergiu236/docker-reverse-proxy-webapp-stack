-- Create application database and user
CREATE DATABASE IF NOT EXISTS `appdb`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'appuser'@'%' IDENTIFIED BY 'apppassword';
GRANT ALL PRIVILEGES ON `appdb`.* TO 'appuser'@'%';

-- Replication user (used by slave)
CREATE USER IF NOT EXISTS 'replicator'@'%' IDENTIFIED BY 'replicatorpassword';
-- REPLICATION SLAVE  : allowed to read the binary log
-- REPLICATION CLIENT : allowed to run SHOW MASTER STATUS / SHOW SLAVE STATUS
GRANT REPLICATION SLAVE, REPLICATION CLIENT ON *.* TO 'replicator'@'%';

FLUSH PRIVILEGES;

USE appdb;

CREATE TABLE IF NOT EXISTS `users` (
    `id`                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`               VARCHAR(120)  NOT NULL,
    `email`              VARCHAR(191)  NOT NULL UNIQUE,
    `password`           VARCHAR(255)  NOT NULL,
    `verification_token` VARCHAR(64)   DEFAULT NULL,
    `is_verified`        TINYINT(1)    NOT NULL DEFAULT 0,
    `created_at`         TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `items` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`     INT UNSIGNED NOT NULL,
    `name`        VARCHAR(255) NOT NULL,
    `description` TEXT         DEFAULT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_items_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
