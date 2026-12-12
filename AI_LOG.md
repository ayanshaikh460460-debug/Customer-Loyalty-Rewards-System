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
