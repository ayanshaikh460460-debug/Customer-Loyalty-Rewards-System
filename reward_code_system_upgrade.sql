-- Run this once after database.sql and upgrade_database.sql.
USE customer_loyalty_rewards;

-- A code may have only one earning transaction.
ALTER TABLE points_transactions
    ADD UNIQUE KEY uq_points_transactions_reward_code (reward_code_id);

-- The unique key allows multiple NULL reward_code_id values, but prevents
-- duplicate earn transactions for the same non-NULL code.
