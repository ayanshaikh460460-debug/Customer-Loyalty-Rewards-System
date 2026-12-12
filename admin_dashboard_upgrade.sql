-- Run once after all existing project migrations.
USE customer_loyalty_rewards;
CREATE TABLE IF NOT EXISTS reward_code_attempts (
 attempt_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 customer_id BIGINT UNSIGNED NOT NULL,
 attempted_code_hint VARCHAR(4) NULL,
 attempt_result ENUM('invalid','already_used','disabled','success') NOT NULL,
 attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_attempt_customer FOREIGN KEY(customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
 INDEX idx_attempt_customer_time(customer_id,attempted_at),
 INDEX idx_attempt_time(attempted_at)
) ENGINE=InnoDB;
