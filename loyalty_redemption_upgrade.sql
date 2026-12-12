-- Run this migration ONCE in phpMyAdmin after selecting customer_loyalty_rewards.
USE customer_loyalty_rewards;

ALTER TABLE reward_redemptions
    ADD COLUMN reward_id BIGINT UNSIGNED NULL AFTER customer_id,
    ADD COLUMN redemption_reference VARCHAR(40) NULL AFTER reward_id,
    ADD COLUMN submission_key CHAR(64) NULL AFTER redemption_reference,
    ADD UNIQUE INDEX uq_redemption_reference (redemption_reference),
    ADD UNIQUE INDEX uq_redemption_submission (submission_key),
    ADD CONSTRAINT fk_redemptions_reward FOREIGN KEY (reward_id)
        REFERENCES rewards(reward_id) ON UPDATE CASCADE ON DELETE RESTRICT;

-- Optional example reward. You can add/edit real rewards later in admin/rewards.php.
INSERT INTO rewards (reward_name, description, points_required, is_active)
SELECT 'Factory Merchandise', 'Redeem points for selected factory merchandise.', 100, 1
WHERE NOT EXISTS (SELECT 1 FROM rewards WHERE reward_name = 'Factory Merchandise');
