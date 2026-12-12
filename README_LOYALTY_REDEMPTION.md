# Loyalty Points and Rewards Redemption Module

## Features
- Admin can add rewards with a name, description and points cost, and activate/deactivate catalogue entries.
- Customers can see their available points, redeem an active reward, and review redemption references and statuses.
- Redemption subtracts points and inserts a points ledger entry in one InnoDB transaction.
- Customer and reward rows are locked with `SELECT ... FOR UPDATE`; the balance update also has a `points_balance >= cost` guard.
- A cryptographically random redemption reference is generated. A one-time form submission key has a unique database index to reject duplicate POST submissions.
- CSRF validation, prepared statements, session authentication and output escaping are used. No JavaScript or Bootstrap.

## Installation
1. Back up the database.
2. In phpMyAdmin select `customer_loyalty_rewards`, open the SQL tab, and run `database/loyalty_redemption_upgrade.sql` once. This migration adds columns and indexes to `reward_redemptions` and links it to the existing `rewards` table.
3. Copy the updated project files into your existing project directory. Preserve your working `db.php` settings (your local MySQL port was configured as 3307).
4. Admin: open `admin/rewards.php` after login and create the reward catalogue.
5. Customer: open `customer/redeem_reward.php` after login, or use the dashboard link.

## Redemption flow
The server loads the reward cost from the database; it never accepts a points amount from the browser. Within a transaction it locks the active reward and customer, checks the current balance, inserts the redemption with a unique reference, deducts the points, inserts a negative `redeem` ledger entry, and commits. Any failure rolls back all three writes. The initial status is `requested`, because physical reward fulfilment may need factory/admin processing.

## Notes
- This implementation deducts points when the redemption request is successfully created. If the factory later rejects a request, a separate admin rejection/refund workflow should return the points in a new transaction; do not manually edit balances.
- Requires MySQL/InnoDB and PHP PDO MySQL. The migration uses `ADD COLUMN IF NOT EXISTS`, supported by current MySQL 8 versions.
