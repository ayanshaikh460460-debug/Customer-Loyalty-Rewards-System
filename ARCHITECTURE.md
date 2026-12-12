# Architecture

## Technology stack and reasons
- **PHP 8.1+**: server-rendered application logic and form handling; suitable for the requested PHP-only backend.
- **MySQL 8.0+/MariaDB + InnoDB**: relational integrity, foreign keys, transactions and row-level locking for single-use code claims and points redemption.
- **PDO**: parameterized SQL, exception-based error handling and native prepared statements.
- **HTML5/CSS3**: accessible forms, tables and responsive layouts without JavaScript or Bootstrap.

## System architecture
```text
+-----------------------+       HTTP forms / HTML       +----------------------+
| Customer browser      | <---------------------------> | customer/*.php       |
+-----------------------+                               +----------+-----------+
                                                                  |
+-----------------------+       HTTP forms / HTML                 |
| Admin browser         | <---------------------------> +----------v-----------+
+-----------------------+                               | admin/*.php          |
                                                        | role/session checks  |
                                                        +----------+-----------+
                                                                   |
                                                        +----------v-----------+
                                                        | includes/session.php |
                                                        | CSRF + session auth  |
                                                        +----------+-----------+
                                                                   |
                                                        +----------v-----------+
                                                        | db.php / PDO         |
                                                        | prepared statements  |
                                                        +----------+-----------+
                                                                   |
                                                        +----------v-----------+
                                                        | MySQL / InnoDB       |
                                                        | customers, admins,  |
                                                        | products, codes,    |
                                                        | rewards, redemptions,|
                                                        | points ledger       |
                                                        +---------------------+
```

## Main application layers
1. **Presentation:** PHP templates emit HTML; CSS files under `assets/css/` provide responsive styling.
2. **Authentication/security:** `includes/session.php` starts secure session cookies, stores CSRF tokens and exposes customer/admin role checks.
3. **Application logic:** pages validate form input, check role and coordinate code claims, points and reward requests.
4. **Data access:** `db.php` creates a PDO connection with exception mode and native prepared statements.
5. **Persistence:** MySQL tables and constraints enforce relationships and important uniqueness rules.

## Database design
- `customers`: identity, password hash, account status and cached points balance.
- `admins`: factory administrator identity, password hash and account status.
- `products`: product/SKU and points-per-box setting.
- `reward_codes`: product-linked code hash, points value, state and redemption owner/time.
- `points_transactions`: append-only-style ledger for earn/redeem/refund/adjustment events.
- `rewards`: reward catalogue name, description, points cost and active state.
- `reward_redemptions`: customer, selected reward snapshot, unique reference, idempotency key, points spent and fulfilment status.
- `reward_code_attempts`: authenticated customer's invalid/already-used/disabled/successful claim attempt log.

## Relationships
```text
products 1 -------- many reward_codes
customers 1 ------- many reward_codes (redeemed_by)
customers 1 ------- many points_transactions
customers 1 ------- many reward_redemptions
rewards 1 --------- many reward_redemptions
reward_codes 1 ---- 0..1 earning points_transactions (unique reward_code_id constraint)
reward_redemptions 1 -- many points_transactions (redeem/refund ledger entries)
admins 1 ---------- many admin-processed redemptions/adjustments
customers 1 ------- many reward_code_attempts
```

## Critical workflows
### Claim box code
Normalize submitted code -> hash it -> start transaction -> select matching code `FOR UPDATE` -> verify unused and active -> mark redeemed -> increment customer's balance by the database-stored code value -> insert earning ledger row -> record attempt -> commit. Roll back on failure. A unique index on `points_transactions.reward_code_id` is a second duplicate-earning safeguard.

### Redeem a reward
Validate CSRF and submitted reward ID -> start transaction -> lock customer row -> read active reward and its server-side cost -> verify sufficient balance -> deduct points with a guarded update -> insert redemption with unique reference/idempotency key -> insert negative ledger row -> commit. Never trust a points amount sent by the browser.

### Admin access
Admin login verifies a password hash and regenerates the session ID. Protected admin pages call `require_admin_login()`. Customer pages similarly require a customer session where needed.

## Known scope limitations
- There is no sales/invoice/order table. Customer purchase history is successful reward-code claim history, not a complete purchase record.
- Physical reward stock, shipping and dispatch are not integrated.
- The current suspicious-attempt table is customer-linked and does not log anonymous attempts.
