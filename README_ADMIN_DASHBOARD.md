# Factory Owner Admin Dashboard

New admin pages: overview, customer list/detail, product CRUD (deactivation preserves history), reward code monitoring, rewards CRUD (deactivation preserves redemption history), redemption history and reports. Admin pages use the existing admin session guard and CSRF helper.

## Migration
Run `database/admin_dashboard_upgrade.sql` once in phpMyAdmin after the existing database, rewards and redemption migrations. This creates `reward_code_attempts` for failed/duplicate claim monitoring. The customer claim handler records invalid, already-used and disabled attempts when this table exists.

## URLs
- `admin/dashboard.php` overview
- `admin/customers.php` and `admin/customer_view.php` customer records and claimed-code history
- `admin/products.php` add/edit/deactivate products
- `admin/dashboard.php` code generation (existing generator) and `admin/codes.php` code status monitoring
- `admin/rewards.php` add/edit/activate/deactivate rewards
- `admin/redemptions.php` redemption history
- `admin/reports.php` daily points activity and top customer balances

Products/rewards with history are deactivated instead of physically deleted to preserve foreign-key integrity. Original reward codes are stored only as hashes; the admin can see code hints, not retrieve original codes. Suspicious attempt monitoring is a basic log of failed/duplicate claims, not an automated fraud verdict.
