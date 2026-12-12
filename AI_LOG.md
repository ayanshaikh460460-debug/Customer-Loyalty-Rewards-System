# AI Development Log

## Prompt 1 — Project foundation
Requested a PHP, MySQL, HTML and CSS-only Customer Loyalty Rewards System for a factory
selling boxed physical products. Requested a beginner-friendly folder structure, database
schema, required starter files and explanations.

## Decisions recorded
- Used PDO with exceptions and native prepared statements.
- Used InnoDB, foreign keys, indexes and `utf8mb4`.
- Used `password_hash()`-compatible password hash columns; no default admin credentials.
- Stored SHA-256 hashes of reward codes rather than plaintext codes.
- Used a points transaction ledger and a cached customer balance.
- Avoided JavaScript and all frameworks.

## Scope note
This prompt creates the project foundation and documentation. Customer/admin workflow pages
are listed in the planned structure but are not yet implemented. They should be developed and
tested in separate steps before the system is used with real customers.


## Prompt: Product Purchase Verification and Reward Code System
- Added admin setup/login/logout, product creation and reward-code generation/export.
- Added customer reward-code claim page and dashboard link.
- Codes are random, stored as SHA-256 hashes, and linked to products with factory-defined points.
- Claims use InnoDB transactions and `SELECT ... FOR UPDATE`; points are read from the database, not the submitted form.
- Added a unique index on `points_transactions.reward_code_id` to guard against duplicate earning transactions.


## Prompt: Loyalty Points and Rewards Redemption Module
- Added admin rewards catalogue management with create and activate/deactivate actions.
- Added customer reward redemption page, available balance, unique reference numbers and redemption history.
- Redemption uses prepared statements, CSRF validation, row locks, guarded balance deduction and a single transaction for redemption + balance + points ledger.
- Added migration for reward_id, redemption_reference and unique submission_key to prevent duplicate form submissions.
- Added responsive CSS and setup documentation.
