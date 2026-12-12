# Customer Loyalty Rewards System

A beginner-friendly starter project for a factory that sells physical products in boxes.
Customers create accounts, enter unique codes printed inside boxes, earn points, and
request rewards. Factory staff manage products, codes, customers and redemptions.

## Technology
- PHP 8.1+
- MySQL 8.0+
- HTML5 and CSS3
- PDO for database access

No JavaScript, Bootstrap, React, or other framework is used.

## Setup
1. Install XAMPP (or PHP + MySQL) and start Apache and MySQL.
2. Copy this folder into `htdocs` (for example `htdocs/customer-loyalty-rewards-system`).
3. Open phpMyAdmin and import `database/database.sql`.
4. Configure database settings using environment variables, or edit the local defaults in `db.php`.
5. Visit `http://localhost/customer-loyalty-rewards-system/`.

## Current status
This is the project foundation: database schema, PDO connection, responsive landing page,
and documentation. The customer/admin folders are planned locations for the next development
steps; authentication, code claiming, point calculations, reward requests and admin workflows
must be implemented before production use.

## Security essentials for the next steps
- Store passwords only with `password_hash()` and verify with `password_verify()`.
- Use prepared statements for every query containing user input.
- Regenerate session IDs after login and enforce role checks on protected pages.
- Add CSRF tokens to all state-changing forms.
- Generate random, unguessable box codes; store a SHA-256 hash, not the original code.
- Claim a code and insert its points transaction inside one database transaction, locking the
  code row (`SELECT ... FOR UPDATE`) to prevent duplicate claims.
- Validate uploads if product images are added; never allow executable files in upload folders.
- Use HTTPS in production, secure session cookie settings, rate limiting and audit logging.
- Do not expose PHP errors or database credentials to visitors.

## Admin setup
No default admin account is inserted. Create the first admin using a protected one-time
setup script that calls `password_hash()`, then remove that script immediately. Do not use
a hard-coded default password.

## Database relationship overview
- One product can have many reward codes.
- One customer can redeem many reward codes.
- One customer can have many points transactions and reward requests.
- One reward code can be associated with at most one earning transaction.
- One redemption can be associated with a points transaction.
- An admin can process many reward requests and make adjustment transactions.

See `ARCHITECTURE.md` and `ASSUMPTIONS.md`.


## Customer module
Customer registration, login, session protection, dashboard and logout are implemented in
`customer/`. Follow `README_CUSTOMER_MODULE.md` and run `database/upgrade_database.sql` once
to add the reward catalogue required by the dashboard.
