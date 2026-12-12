# Assumptions

1. Each eligible physical box contains one unique, single-use reward code.
2. A code belongs to one product and has a fixed points value when generated.
3. The product's `points_per_box` is the default used when generating codes; the code stores
   its own `points_value` so future product changes do not alter already printed codes.
4. Customers register with a unique email. Phone is optional and, when supplied, unique.
5. Customers cannot transfer points to another customer.
6. Points are whole numbers. `points_balance` is a cached balance for quick display; the
   points transaction ledger is the audit record. Every balance change must update both
   inside the same SQL transaction.
7. Reward requests spend points according to the selected reward's cost. For this starter
   schema the requested reward is stored as text; a future version may add a `rewards` catalog.
8. A reward request begins as `requested`. Admins can approve, reject or mark it fulfilled.
   If rejected/cancelled after points were deducted, the application must issue a refund
   transaction and restore the balance.
9. Admin accounts are created by the factory owner; public admin registration is not allowed.
10. A reward code is stored as a SHA-256 hash. The original code is shown only when generated
    for printing/packaging and is not recoverable from the database.
11. Deleting customers/products is restricted where financial or reward history refers to
    them. Prefer deactivation over deletion.
12. Currency, shipping, tax and physical reward inventory are outside the initial scope.
