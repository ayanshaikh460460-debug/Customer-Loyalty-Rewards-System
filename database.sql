-- Customer Loyalty Rewards System
-- Target: MySQL 8.0+ / InnoDB / utf8mb4
CREATE DATABASE IF NOT EXISTS customer_loyalty_rewards
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE customer_loyalty_rewards;

CREATE TABLE customers (
    customer_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(25) NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    points_balance INT UNSIGNED NOT NULL DEFAULT 0,
    account_status ENUM('active','blocked') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE admins (
    admin_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    account_status ENUM('active','disabled') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login_at DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(160) NOT NULL,
    product_sku VARCHAR(80) NOT NULL UNIQUE,
    description TEXT NULL,
    points_per_box INT UNSIGNED NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE reward_codes (
    reward_code_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    code_hash CHAR(64) NOT NULL UNIQUE,
    code_hint VARCHAR(8) NULL,
    points_value INT UNSIGNED NOT NULL,
    code_status ENUM('unused','redeemed','disabled') NOT NULL DEFAULT 'unused',
    redeemed_by_customer_id BIGINT UNSIGNED NULL,
    redeemed_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_codes_product FOREIGN KEY (product_id)
        REFERENCES products(product_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_codes_customer FOREIGN KEY (redeemed_by_customer_id)
        REFERENCES customers(customer_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_codes_status (code_status),
    INDEX idx_codes_customer (redeemed_by_customer_id)
) ENGINE=InnoDB;

CREATE TABLE reward_redemptions (
    redemption_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id BIGINT UNSIGNED NOT NULL,
    reward_description VARCHAR(255) NOT NULL,
    points_spent INT UNSIGNED NOT NULL,
    redemption_status ENUM('requested','approved','rejected','fulfilled','cancelled') NOT NULL DEFAULT 'requested',
    admin_id BIGINT UNSIGNED NULL,
    admin_note VARCHAR(500) NULL,
    requested_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    processed_at DATETIME NULL,
    CONSTRAINT fk_redemptions_customer FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_redemptions_admin FOREIGN KEY (admin_id)
        REFERENCES admins(admin_id) ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_redemptions_customer (customer_id),
    INDEX idx_redemptions_status (redemption_status)
) ENGINE=InnoDB;

CREATE TABLE points_transactions (
    transaction_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id BIGINT UNSIGNED NOT NULL,
    reward_code_id BIGINT UNSIGNED NULL,
    redemption_id BIGINT UNSIGNED NULL,
    admin_id BIGINT UNSIGNED NULL,
    transaction_type ENUM('earn','redeem','adjustment','refund') NOT NULL,
    points_change INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_transactions_customer FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_transactions_code FOREIGN KEY (reward_code_id)
        REFERENCES reward_codes(reward_code_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_transactions_redemption FOREIGN KEY (redemption_id)
        REFERENCES reward_redemptions(redemption_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_transactions_admin FOREIGN KEY (admin_id)
        REFERENCES admins(admin_id) ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_transactions_customer_date (customer_id, created_at),
    INDEX idx_transactions_code (reward_code_id),
    INDEX idx_transactions_redemption (redemption_id)
) ENGINE=InnoDB;

-- Create the first admin through a one-time setup script or PHP password_hash().
-- Do not store a plain-text password in this SQL file.
