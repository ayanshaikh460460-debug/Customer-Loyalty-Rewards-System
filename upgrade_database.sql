-- Run this once on an existing customer_loyalty_rewards database.
-- This adds the rewards catalogue used by the customer dashboard.
USE customer_loyalty_rewards;

CREATE TABLE IF NOT EXISTS rewards (
    reward_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reward_name VARCHAR(160) NOT NULL,
    description VARCHAR(500) NULL,
    points_required INT UNSIGNED NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_rewards_active_points (is_active, points_required)
) ENGINE=InnoDB;

-- Optional sample rewards for dashboard testing.
INSERT INTO rewards (reward_name, description, points_required, is_active)
SELECT 'Sample Gift', 'A sample reward item. Replace this with your factory reward.', 100, 1
WHERE NOT EXISTS (SELECT 1 FROM rewards WHERE reward_name = 'Sample Gift');

-- IMPORTANT:
-- The original database schema has no sales/orders table. The dashboard's
-- "Purchase / Box Code History" therefore shows products whose reward codes
-- the customer has successfully claimed. For true invoice-level purchase
-- history, add a separate orders/purchases module and record sales at checkout.
