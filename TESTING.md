# Testing Report

## Environment and scope
- Static PHP syntax validation was run in the available development workspace using `php -l` for every `.php` file.
- Result: **21 PHP files checked; 21 passed syntax validation; 0 syntax errors.**
- The development workspace does not provide the user's running XAMPP/MySQL database or browser session. Therefore live database, end-to-end and security outcomes below are **Not Run / Pending**, not falsely reported as passed.

## Test cases

| ID | Test | Expected result | Actual result | Status |
|---|---|---|---|---|
| PHP-01 | Run PHP syntax lint on all PHP files | No syntax errors | 21 files passed `php -l` | PASS |
| DB-01 | Connect through `db.php` to local MySQL | PDO connects using configured host/port/database/user | User previously confirmed local app connected after setting port 3307; not re-run in this audit | PARTIAL |
| AUTH-01 | Customer registration | Valid customer created; duplicate email/phone rejected | Requires local XAMPP test | NOT RUN |
| AUTH-02 | Customer login/logout | Password verified; session starts/ends | Requires local XAMPP test | NOT RUN |
| AUTH-03 | Admin setup/login/logout | Admin password verified; protected routes require admin role | Requires local XAMPP test | NOT RUN |
| CODE-01 | Claim valid unused code | Code marked redeemed; stored points credited; ledger row created | Requires local database test | NOT RUN |
| CODE-02 | Claim same code twice | Second claim rejected; no extra points | Requires concurrent/repeat test | NOT RUN |
| CODE-03 | Two customers claim same code simultaneously | Exactly one succeeds | Requires concurrent database test | NOT RUN |
| CODE-04 | Invalid/disabled code | Claim rejected and attempt recorded where supported | Requires local database test | NOT RUN |
| POINT-01 | Points calculation | Uses `reward_codes.points_value`, not browser input | Requires end-to-end database test | NOT RUN |
| REWARD-01 | Redeem with sufficient points | Balance decreases once; redemption/reference/ledger saved | Requires local database test | NOT RUN |
| REWARD-02 | Redeem with insufficient points | Rejected; balance never becomes negative | Requires local database test | NOT RUN |
| REWARD-03 | Duplicate form submission | Same submission cannot create a second debit | Requires local database test | NOT RUN |
| ADMIN-01 | Dashboard statistics | Counts and point totals match database records | Requires local database test | NOT RUN |
| CUSTOMER-01 | Customer purchase/box history | Shows claimed product-code history | Requires local database test; this is not invoice history | NOT RUN |
| SEC-01 | SQL injection probes | Input treated as data; no query alteration | Code review only; penetration test pending | NOT RUN |
| SEC-02 | Password storage | Passwords stored using `password_hash()` and checked with `password_verify()` | Static code review; live account test pending | PARTIAL |
| SEC-03 | Session protection | Session ID regenerated at login; HttpOnly/SameSite cookies; role checks | Static code review; browser test pending | PARTIAL |
| SEC-04 | Unauthorized admin access | Anonymous/customer cannot access admin pages | Requires local browser test | NOT RUN |
| SEC-05 | Duplicate code prevention | Unique code hash and unique earning transaction constraint | Schema reviewed; migration execution/DB constraint test pending | PARTIAL |
| SEC-06 | Invalid input/XSS | Inputs validated and output escaped | Manual security review/penetration tests pending | NOT RUN |
| SEC-07 | File/database security | No secrets in repo; least-privilege DB user; safe deployment | Deployment review pending | NOT RUN |

## Local XAMPP test procedure
1. Start Apache and MySQL.
2. Confirm the MySQL port in XAMPP; this user's setup previously used `3307`.
3. Import `database/database.sql` and run the four migrations in the order in `README.md`.
4. Create the first admin, then remove `admin/setup.php`.
5. Register a test customer and generate a small batch of test codes for a test product.
6. Claim one code; verify the balance and `points_transactions` row in phpMyAdmin.
7. Attempt the same code again and confirm no additional points are added.
8. Redeem a reward with enough points; verify the balance, reference and ledger row.
9. Attempt a reward costing more than the balance and confirm it is rejected.
10. Open admin dashboard/reports and compare the totals with the underlying tables.
11. Log out and try to open a protected admin URL directly; it should redirect to admin login.
12. Record actual outcomes and update the Actual result/Status column. Test simultaneous claims with two separate browser sessions if possible.

## Release gate
Do not describe the application as fully production-tested until all NOT RUN cases have been executed on the target XAMPP/MySQL installation and reviewed. Before public use, also perform a security review, backup/restore test, HTTPS deployment and database privilege review.
