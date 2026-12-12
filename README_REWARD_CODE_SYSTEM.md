# Product Purchase Verification and Reward Code System

## Files added
- `admin/setup.php`: one-time first-admin account creation.
- `admin/login.php`, `admin/logout.php`: admin authentication.
- `admin/products.php`: add products and define factory points per box.
- `admin/dashboard.php`, `admin/generate_codes.php`, `admin/download_codes.php`: generate and export one-time display codes.
- `customer/claim_code.php`: customer code verification and points claim.
- `database/reward_code_system_upgrade.sql`: adds a unique transaction constraint.
- `assets/css/rewards.css`: responsive styling; no JavaScript or Bootstrap.

## Database upgrade
1. Open phpMyAdmin and select `customer_loyalty_rewards`.
2. Open the SQL tab and run `database/reward_code_system_upgrade.sql` once.
3. If it says the index already exists, do not run it again; check the `points_transactions` indexes.

## Admin setup and code generation
1. Visit `http://localhost/customer-loyalty-rewards-system/admin/setup.php`.
2. Create the first admin using a strong password (10+ characters).
3. Delete `admin/setup.php` after creating the admin.
4. Sign in at `/admin/login.php`.
5. Open Manage Products and add a product with a unique SKU and points-per-box value.
6. On the admin dashboard choose a product and quantity, then generate codes.
7. Copy/download the generated codes immediately. Plain-text codes are shown only once; only SHA-256 hashes are stored in the database. Print the codes and place one unique code inside each product box.

## Customer claim flow
1. Customer signs in and opens Claim Box Points from the dashboard.
2. Customer enters the code printed inside the box.
3. The server normalizes the code and hashes it; the browser never supplies a points amount.
4. Within one InnoDB transaction, PHP locks the code row (`SELECT ... FOR UPDATE`), confirms it exists and is unused, marks it redeemed, increments the customer's points balance using the stored points value, and inserts an `earn` row in `points_transactions`.
5. The transaction commits only if every operation succeeds. Otherwise it rolls back. A redeemed code cannot be claimed again.

## Security notes
- Use InnoDB tables and HTTPS in production.
- Keep `db.php` credentials private and never commit real production credentials.
- Generated raw codes cannot be recovered from the database; retain the exported print file securely until packaging is complete.
- The migration's unique index prevents more than one points transaction for a non-NULL reward_code_id.
- Database row locking serializes simultaneous claims of the same code. A second customer waits, then sees the code is already redeemed.
- CSRF token, prepared statements, password hashing, account-status check and output escaping are used.
