# AI Development Log — Six Project Prompts

This log summarizes the six development prompts used in the project workflow. The descriptions preserve the requested scope without claiming that every live integration test was performed by the AI.

## Prompt 1 — Customer Loyalty Rewards System foundation
Requested a factory loyalty system for physical products sold in boxes, using PHP, MySQL, HTML and CSS only. Established the project structure, base schema, PDO connection and documentation. The base schema includes customers, admins, products, reward codes, redemptions and points transactions.

## Prompt 2 — Product Purchase Verification and Reward Code System
Requested admin code generation, product association, customer code verification, one-time redemption, points awarding, transaction logging and fraud prevention. Implemented hashed unique codes, stored points values, transaction/row-lock workflow, code export and customer claim flow.

## Prompt 3 — Loyalty Points and Rewards Redemption Module
Requested a rewards catalogue, balance display, sufficient-balance validation, point deduction, redemption records, unique references, history and duplicate/negative-balance protection. Added reward catalogue and redemption migrations/pages, CSRF checks, database transaction logic and responsive styling.

## Prompt 4 — Factory Owner Admin Dashboard
Requested admin login/logout, statistics, customer/product/code/reward management, suspicious attempt monitoring and reports. Added dashboard, customer views, product/reward/code management, redemption history and reports. Added a customer-linked reward-code attempt log migration.

## Prompt 5 — Database connection troubleshooting
Resolved the local PDO connection failure. The phpMyAdmin query result showed the local MySQL server port was `3307`; the local PDO DSN was updated to include that port. The user confirmed the registration/dashboard pages subsequently ran.

## Prompt 6 — Review and finalize complete system
Requested PHP/database/workflow/security review, documentation completion and GitHub publication instructions. Performed PHP syntax linting on every PHP file in the available project folder; all passed. Updated README, assumptions, architecture, AI log and testing report. Live XAMPP/MySQL/browser/security tests still require execution on the user's machine and are clearly marked pending in `TESTING.md`.

## Documented AI mistakes / corrections

### Mistake 1 — Incorrectly described the initial project as only a foundation
The early README described customer/admin modules as planned even though later prompts had implemented them. This was identified by comparing the README against the actual PHP file tree. The README was corrected to describe the implemented modules and the real migration sequence.

### Mistake 2 — Inconsistent table naming in the admin-attempt explanation
The existing code table is `reward_codes` (plural), while the additional suspicious-attempt log is `reward_code_attempts`. A conversation response incorrectly treated the user's `reward_code` wording as if it were the exact table name. The actual SQL schema was inspected and the documentation now distinguishes `reward_codes` from `reward_code_attempts`.

### Mistake 3 — Suggested a direct admin code-list URL without verifying its route
The actual project route is `admin/codes.php`, not the previously suggested `admin/reward-codes.php` or `admin/code.php`. The file tree was checked and the project documentation now uses the actual `admin/codes.php` route.

## Integrity note
The six prompt entries above are concise summaries of the six project workflow prompts, not verbatim transcripts. No credentials or real customer information are recorded here.
