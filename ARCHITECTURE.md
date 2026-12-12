# Architecture

## Application layers
1. **Presentation:** PHP pages render HTML forms and tables; CSS provides responsive styling.
2. **Application logic:** PHP validates input, checks sessions/roles and coordinates workflows.
3. **Data access:** `db.php` provides a PDO connection; prepared statements are used by page logic.
4. **Database:** MySQL stores customers, admins, products, single-use codes, points ledger entries
   and reward requests.

## Suggested folder structure
```text
customer-loyalty-rewards-system/
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── products.php
│   ├── reward-codes.php
│   ├── customers.php
│   └── redemptions.php
├── customer/
│   ├── register.php
│   ├── login.php
│   ├── dashboard.php
│   ├── claim-code.php
│   ├── points-history.php
│   └── redeem.php
├── assets/
│   └── css/
│       └── style.css
├── database/
│   └── database.sql
├── includes/
│   ├── auth.php
│   ├── csrf.php
│   ├── functions.php
│   └── header.php
├── db.php
├── index.php
├── .env.example
├── README.md
├── ASSUMPTIONS.md
├── ARCHITECTURE.md
└── AI_LOG.md
```

## Main workflows
### Earn points
Customer submits a box code -> normalize and hash it -> begin transaction -> lock matching
unused code -> mark it redeemed by the customer -> insert positive `points_transactions`
row -> increment `customers.points_balance` -> commit. Roll back on any failure.

### Redeem points
Customer submits a reward request -> begin transaction -> lock customer row -> confirm
sufficient balance -> deduct points -> insert `reward_redemptions` row and negative ledger
transaction -> commit. If later rejected/cancelled, add a refund ledger row and restore balance.

### Admin management
Admin authenticates -> session role is checked on every admin page -> creates products and
generates unique codes -> reviews customers and reward requests -> records decisions and
adjustments with an admin reference.

## Database relationship summary
- `products` 1-to-many `reward_codes`
- `customers` 1-to-many `reward_codes` (codes claimed by a customer)
- `customers` 1-to-many `points_transactions`
- `customers` 1-to-many `reward_redemptions`
- `reward_codes` 1-to-many `points_transactions` structurally, but application logic should
  permit only one `earn` transaction per code (enforce with an additional unique constraint
  on `reward_code_id` for earning rows if desired, or use a dedicated unique claim table).
- `reward_redemptions` 1-to-many `points_transactions` structurally; application logic should
  create one initial redeem transaction and any later refund transaction.
- `admins` 1-to-many processed redemptions and adjustment transactions.

## Important implementation rule
Never update a customer's points balance without inserting the matching ledger transaction
in the same database transaction. Use row locks to avoid race conditions.
