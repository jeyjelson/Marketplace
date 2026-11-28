-- Marketplace schema (MySQL 8 / MariaDB 10.4+)
-- Run:  mysql -u root -p < schema.sql

DROP DATABASE IF EXISTS marketplace;
CREATE DATABASE marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE marketplace;

CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(80)  NOT NULL,
    email         VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('buyer','seller','admin') NOT NULL DEFAULT 'buyer',
    bio           TEXT NULL,
    avatar        VARCHAR(255) NULL,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    balance       DECIMAL(10,2) NOT NULL DEFAULT 100.00,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL UNIQUE,
    icon VARCHAR(16) NOT NULL DEFAULT '📦'
) ENGINE=InnoDB;

CREATE TABLE listings (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    seller_id   INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    title       VARCHAR(140) NOT NULL,
    description TEXT NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    quantity    INT UNSIGNED NOT NULL DEFAULT 1,
    item_condition ENUM('new','like new','good','fair') NOT NULL DEFAULT 'good',
    location    VARCHAR(100) NULL,
    status      ENUM('active','sold') NOT NULL DEFAULT 'active',
    featured    TINYINT(1) NOT NULL DEFAULT 0,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id)   REFERENCES users(id)      ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE listing_images (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    listing_id INT UNSIGNED NOT NULL,
    filename   VARCHAR(255) NOT NULL,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reviews (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    listing_id INT UNSIGNED NOT NULL,
    user_id    INT UNSIGNED NOT NULL,
    rating     TINYINT UNSIGNED NOT NULL,
    body       TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cart_items (
    user_id    INT UNSIGNED NOT NULL,
    listing_id INT UNSIGNED NOT NULL,
    quantity   INT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (user_id, listing_id),
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    buyer_id        INT UNSIGNED NOT NULL,
    total           DECIMAL(10,2) NOT NULL,
    status          ENUM('placed','shipped','completed') NOT NULL DEFAULT 'placed',
    payment_method  ENUM('standard','wallet') NOT NULL DEFAULT 'standard',
    discount_code   VARCHAR(40) NULL,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    -- shipping address is snapshotted (like order_items) so it survives the address being edited/deleted
    ship_name       VARCHAR(120) NULL,
    ship_line1      VARCHAR(160) NULL,
    ship_line2      VARCHAR(160) NULL,
    ship_city       VARCHAR(80)  NULL,
    ship_postcode   VARCHAR(20)  NULL,
    ship_country    VARCHAR(60)  NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- title/price are snapshots so order history survives listing deletion
CREATE TABLE order_items (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id   INT UNSIGNED NOT NULL,
    listing_id INT UNSIGNED NULL,
    seller_id  INT UNSIGNED NOT NULL,
    title      VARCHAR(140) NOT NULL,
    price      DECIMAL(10,2) NOT NULL,
    quantity   INT UNSIGNED NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE SET NULL,
    FOREIGN KEY (seller_id)  REFERENCES users(id)    ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE threads (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    listing_id INT UNSIGNED NULL,
    buyer_id   INT UNSIGNED NOT NULL,
    seller_id  INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_thread (listing_id, buyer_id, seller_id),
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE SET NULL,
    FOREIGN KEY (buyer_id)   REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (seller_id)  REFERENCES users(id)    ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE messages (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    thread_id  INT UNSIGNED NOT NULL,
    sender_id  INT UNSIGNED NOT NULL,
    body       TEXT NOT NULL,
    is_read    TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (thread_id) REFERENCES threads(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id)   ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favourites (
    user_id    INT UNSIGNED NOT NULL,
    listing_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, listing_id),
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE discount_codes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    seller_id   INT UNSIGNED NOT NULL,
    code        VARCHAR(40) NOT NULL,
    percent_off TINYINT UNSIGNED NOT NULL,
    max_uses    INT UNSIGNED NULL,
    uses_count  INT UNSIGNED NOT NULL DEFAULT 0,
    is_active   TINYINT(1) NOT NULL DEFAULT 1,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_seller_code (seller_id, code),
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE addresses (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    label      VARCHAR(40)  NOT NULL DEFAULT 'Home',
    line1      VARCHAR(160) NOT NULL,
    line2      VARCHAR(160) NULL,
    city       VARCHAR(80)  NOT NULL,
    postcode   VARCHAR(20)  NOT NULL,
    country    VARCHAR(60)  NOT NULL,
    is_default TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reports (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT UNSIGNED NOT NULL,
    target_type ENUM('listing','review') NOT NULL,
    target_id   INT UNSIGNED NOT NULL,
    reason      VARCHAR(500) NOT NULL,
    status      ENUM('open','removed','dismissed') NOT NULL DEFAULT 'open',
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- v1: audit trail (who did what, when, from where)
CREATE TABLE audit_log (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_id    INT UNSIGNED NULL,
    actor      VARCHAR(160) NULL,
    event      VARCHAR(60)  NOT NULL,
    detail     VARCHAR(500) NULL,
    ip         VARCHAR(45)  NULL,
    INDEX idx_audit_time (created_at),
    INDEX idx_audit_event (event),
    INDEX idx_audit_user (user_id)
) ENGINE=InnoDB;

-- v1: failed-login tracking for rate limiting
CREATE TABLE login_attempts (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email        VARCHAR(160) NOT NULL,
    ip           VARCHAR(45)  NOT NULL,
    attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_la_email (email, attempted_at),
    INDEX idx_la_ip (ip, attempted_at)
) ENGINE=InnoDB;
