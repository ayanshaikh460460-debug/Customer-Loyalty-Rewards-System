# Customer Loyalty Rewards System

A PHP/MySQL loyalty application for a factory that sells physical products in boxes. Customers register, claim a one-time code printed inside a box, earn points, and request rewards. Factory administrators manage customers, products, codes, rewards and reports.

## Features
- Customer registration, login, logout and points dashboard.
- Admin setup/login/logout and role-protected management pages.
- Product management and generation/export of unique box reward codes.
- Code verification and one-time redemption with points credited from the stored code value.
- Rewards catalogue, points redemption, unique redemption references and history.
- Admin dashboard statistics, customer/code/reward management and basic reports.
- PDO prepared statements, password hashing, CSRF tokens, session ID regeneration and InnoDB transactions.

## Technology stack
- PHP 8.1+ (PDO MySQL; `mbstring` is recommended/enabled for registration validation).
- MySQL 8.0+ / MariaDB with InnoDB and `utf8mb4`.
- HTML5 and CSS3.
- No JavaScript, Bootstrap or PHP framework is required.

## XAMPP installation
1. Install XAMPP with PHP, Apache and MySQL/MariaDB.
2. Copy the project folder to `C:\xampp\htdocs\customer-loyalty-rewards-system`.
3. Start Apache and MySQL in XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin`.
5. Import `database/database.sql` first. This creates the `customer_loyalty_rewards` database and core tables.
6. Select `customer_loyalty_rewards` and run these migration files **in this order**, each once:
   - `database/upgrade_database.sql`
   - `database/reward_code_system_upgrade.sql`
   - `database/loyalty_redemption_upgrade.sql`
   - `database/admin_dashboard_upgrade.sql`
7. Configure `db.php` for the local MySQL host, port, database, username and password. The current development defaults are `127.0.0.1`, port `3307`, database `customer_loyalty_rewards`, user `root`, and blank password. Change these to match your XAMPP installation. Never use these development defaults blindly on a hosted server.
8. Open `http://localhost/customer-loyalty-rewards-system/`.
9. Create the first admin at `http://localhost/customer-loyalty-rewards-system/admin/setup.php`. After successful setup, remove or rename `admin/setup.php` so it cannot be used again.
10. Log in at `/admin/login.php`, create products/rewards and generate box codes. Save the generated code export securely; only hashes/hints are retained in the database.
11. Customers register at `/customer/register.php`, log in, claim box codes and redeem rewards.

## Database migrations
`database.sql` is the base schema. The four upgrade scripts add the rewards catalogue, a unique earning-transaction constraint, redemption metadata/duplicate-submission protection, and suspicious code-attempt logging. Back up the database before applying migrations. Run each migration once; the `ALTER TABLE` migrations are not guaranteed to be safely repeatable.

## XAMPP database port
The user's local setup was observed using MySQL port `3307`. Your installation may use `3306`; set `$dbPort` in `db.php` to the actual port shown by your XAMPP/MySQL configuration.

## Security and production notes
- Passwords are stored with PHP password hashing, never as plain text.
- User input is bound through PDO prepared statements; output should be HTML-escaped.
- Reward code values are generated randomly and stored as SHA-256 hashes. Download/retain the plaintext code export at generation time for printing/packaging.
- Code claims and points redemption must run inside database transactions with row locks and unique constraints.
- Protect `admin/setup.php` by removing it after first admin creation.
- `.env.example` is documentation only: PHP does not automatically load it. Configure environment variables in Apache/hosting or update local development values in `db.php`.
- Before public production deployment, use HTTPS, a non-root database user with least privilege, strong secrets, backups, rate limiting, logging/monitoring and a security review. Do not publish real credentials or generated customer data.

## Project documentation
- `ASSUMPTIONS.md` — business and technical assumptions.
- `AI_LOG.md` — six development prompt summaries, decisions and documented corrections.
- `ARCHITECTURE.md` — stack, architecture and database relationships.
- `TESTING.md` — checks performed and tests still requiring a live XAMPP database.
- `README_*` — module-specific setup notes.

## Verification status
All PHP files passed `php -l` syntax validation in the development workspace. A live browser/MySQL integration and security test against your local XAMPP instance cannot be truthfully marked passed from this workspace; follow `TESTING.md` and record the results from your machine.
