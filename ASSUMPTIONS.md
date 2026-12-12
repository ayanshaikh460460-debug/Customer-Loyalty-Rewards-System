# Assumptions

1. **One eligible box has one code.** Each physical product box contains a single unique code; this makes the code the claim unit and prevents repeated earning from the same box.
2. **Codes belong to a product.** A generated code references one product so the factory can audit which product generated the points.
3. **Points are fixed when a code is generated.** The code row stores `points_value`; later edits to a product's points-per-box do not change already printed codes.
4. **Codes are single-use.** A successful claim changes the code state to redeemed and records the customer/time. Reuse is rejected.
5. **Customers identify themselves by email.** Email is unique; the phone field is optional in the base schema and unique when supplied. The current registration page requires a phone number, so this is a schema flexibility rather than a promise that the UI accepts blank phones.
6. **Points are whole numbers.** Fractional points are not supported. `customers.points_balance` is a cached balance and `points_transactions` is the audit ledger; both must be updated in the same transaction.
7. **Customers cannot transfer points.** No transfer feature or transfer table is included.
8. **A redemption request spends points at submission.** The customer balance is debited when the request is created and the status starts as `requested`. A future reject/cancel workflow must create a refund ledger transaction and restore the balance atomically.
9. **Reward catalogue entries are managed by admins.** Customers can only redeem active rewards and cannot submit their own points cost.
10. **Redemption references are unique.** Each redemption receives a generated reference for customer support and audit.
11. **Admin accounts are not publicly self-registered.** The first administrator is created through the one-time setup page; remove that page after use.
12. **Reward codes are stored as SHA-256 hashes.** Plaintext codes are shown/exported only at generation time. If the export is lost, the original code cannot be recovered from the hash.
13. **Suspicious attempt monitoring applies to authenticated customers.** The attempt log links an attempt to a customer; anonymous attempts are not represented by the current table design.
14. **Historical records are preserved.** Products/rewards should be deactivated instead of physically deleted when historical code/redemption records depend on them.
15. **Purchase history means claimed box-code history.** The original schema has no invoice/order/sales tables, so the customer dashboard cannot show actual retail purchase invoices. It shows successful product-code claims instead.
16. **Physical fulfilment is outside the software's automated scope.** Redemption status records the request/processing lifecycle; shipping, inventory and dispatch integration are not included.
17. **Local XAMPP defaults are development-only.** The observed local MySQL port is `3307`, but another XAMPP installation may use `3306`. Credentials must match the local installation and must not be published.
18. **Supported environment.** The project targets PHP 8.1+ and MySQL 8.0+/compatible MariaDB with InnoDB. `mbstring` is expected by the registration validation code.
