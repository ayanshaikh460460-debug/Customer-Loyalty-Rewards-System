# Customer Registration and Login Module

## Files added
- `customer/register.php`: validates registration and stores a password hash.
- `customer/login.php`: authenticates by email and `password_verify()`.
- `customer/dashboard.php`: displays points, available rewards, claimed-box activity,
  points ledger and reward request history.
- `customer/logout.php`: destroys the customer session.
- `includes/session.php`: session configuration, login guard and CSRF helpers.
- `assets/css/customer.css`: responsive styling for customer pages.
- `database/upgrade_database.sql`: adds the `rewards` catalogue required by the dashboard.

## Setup on XAMPP
1. Put the project folder inside `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and select the existing `customer_loyalty_rewards` database.
4. Import `database/upgrade_database.sql` once.
5. Check `db.php` database host/name/user/password settings.
6. Open `http://localhost/customer-loyalty-rewards-system/customer/register.php`.
7. Register a test customer, then logout and login again.
8. Open the dashboard and confirm the points/rewards/history sections display.

## Registration/login security
- Passwords are stored using `password_hash()` and checked using `password_verify()`.
- SQL uses PDO prepared statements.
- Email is checked before insert and is also protected by the database UNIQUE constraint.
- Session ID is regenerated after successful registration/login.
- Customer pages require an authenticated customer session.
- Forms use CSRF tokens and output is HTML-escaped.

## Dashboard data note
The provided base schema does not contain a sales/order table. The dashboard therefore labels
its purchase-related list "Purchase / Box Code History": it shows product boxes whose reward
codes the customer has claimed. It is not proof of every purchase/invoice. A true purchase
history requires an order/sales table and a workflow that records each sale.

The `rewards` table is added by `upgrade_database.sql` because the original six-table schema
does not include a reward catalogue. The dashboard only displays active rewards. Reward
request submission is not implemented in this module.
