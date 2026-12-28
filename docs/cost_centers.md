# CostCenters Service


```http request
GET https://api.revenexx.com/v1/cost-centers/budget-changes
```

** Returns the entries that moved budget money: openings, reservations, orders, adjustments and rollovers. Entries are never changed or removed. Filter by `budget_id`, `cost_center_id`, `purchase_request_id` or `order_id` to follow one of them. Every column that is not a JSON field doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/budget-changes/{id}
```

** Returns one entry with the balance before and after it, the signed amount, the reason and, where there is one, the purchase request or order behind it. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the budget change. |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/budgets
```

** Returns budgets, one page at a time. Filter by `cost_center_id` for the budgets of one centre. Discarded drafts are left out unless `discarded` asks for them. Every column that is not a JSON field doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |
| discarded | string | Discarded drafts are left out by default. 'include' lists them among the rest, 'only' lists nothing else. Any other value is refused with 400. |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/budgets
```

** Opens a budget on a cost centre and writes its first entry, which sets `remaining_value` to `initial_value`. For a budget with a period, name `period_start` and `period_length` in months; `period_end` is calculated from them. With `recurring: true` the next period opens by itself once this one has ended, and `takeover` decides what carries over: `never` (the default), `always`, or `limited` with a `limit`. A tracking-only centre takes no budget (409 `tracking_only`). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean |  |  |
| cost_center_id | string |  |  |
| initial_value | number |  |  |
| metadata | object |  |  |
| name | string |  |  |
| period_length | integer |  |  |
| period_start | string |  |  |
| recurring | boolean |  |  |
| sequence | integer |  |  |
| takeover | object |  |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/budgets/rollover/run
```

** Closes every recurring budget whose period has ended and opens the next period. What `takeover` allows is moved to the new budget and the unspent rest is written off; an overspend stays on the period that ended. The platform runs this on a schedule, so a call is needed only to run it early or for a given `today`. A period already rolled is skipped. A period that ended longer ago than it lasted is not rolled and is listed under `stale`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| today | string |  |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/budgets/{id}
```

** Returns one budget with its allowance (`initial_value`) and what is left of it (`remaining_value`). Amounts are in the currency of the cost centre. An unknown id answers 404; a discarded budget is still returned. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the budget. |  |


```http request
PUT https://api.revenexx.com/v1/cost-centers/budgets/{id}
```

** Changes the fields the body names. `remaining_value` cannot be written; use the adjust operation. `initial_value` can be corrected, but the balance does not move with it. The period, `recurring` and `takeover` can be changed only while nothing but the opening entry exists and the budget does not follow an earlier one (409 `budget_in_use`). A discarded budget takes no change (409 `budget_discarded`). A budget cannot be deleted: set `active: false` to retire it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the budget. |  |
| active | boolean |  |  |
| cost_center_id | string |  |  |
| initial_value | number |  |  |
| metadata | object |  |  |
| name | string |  |  |
| period_length | integer |  |  |
| period_start | string |  |  |
| recurring | boolean |  |  |
| sequence | integer |  |  |
| takeover | object |  |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/budgets/{id}/adjust
```

** Corrects what is left on a budget by hand. Send exactly one of `amount`, which is added to the balance and may be negative, or `target`, the balance to end on. `actor` is required and is recorded with the entry. A discarded budget is refused with 409 `budget_discarded`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the budget. |  |
| actor | string |  |  |
| amount | number |  |  |
| currency | string | ISO 4217 code the amount is stated in. Omit to be read in the cost centre's (or the personal limit's) own currency; a code that differs from it is refused with 409 currency_mismatch. |  |
| note | string |  |  |
| target | number |  |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/budgets/{id}/discard
```

** Sets aside a budget nobody has used. Its balance is written to zero, and the budget becomes inactive and keeps its entries; it cannot be reopened. Only a budget with nothing but its opening entry, and no period before or after it, can be discarded. Any other is refused with 409 `budget_in_use`, and one already discarded with 409 `budget_discarded`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the budget. |  |
| actor | string |  |  |
| note | string |  |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/commit
```

** Books an order that never had a reservation against the budgets of its cost centres. An allocation that cannot be booked refuses the whole call before anything moves. Tracking-only centres are listed under `skipped`. A repeat for the same `order_id` books nothing again and answers `idempotent: true`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| allocations | array |  |  |
| contact_id | string |  |  |
| currency | string | ISO 4217 code the amount is stated in. Omit to be read in the cost centre's (or the personal limit's) own currency; a code that differs from it is refused with 409 currency_mismatch. |  |
| dry_run | boolean | true runs the pre-flight (currency, no active budget, tracking-only centres) and answers as the real call would — same status, skipped and refusal — while writing nothing and claiming no key. The purchase request / order id may then be omitted. |  |
| note | string |  |  |
| order_id | string |  |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/confirm
```

** Turns the reservation of a purchase request into a booked order. The money already moved when it was reserved, so the balance stays the same and an entry records the `order_id`. A repeat answers `idempotent: true`. Refused with 409 when the reservation was withdrawn or nothing is reserved. A request booked only to tracking-only centres never holds anything: name its centres in `allocations` and the call succeeds without an entry. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| allocations | array | Optional: the request's allocations (the reserve's shape; an empty array is the same as none, and only cost_center_id is read), used only to classify its cost centres by budget type. A request holding no reservation whose every centre is tracking-only is then settled with nothing written; one naming a monetary centre, or naming none, is refused with 409 as before. Amounts are read from the ledger, never from here. |  |
| currency | string | ISO 4217 code the amount is stated in. Omit to be read in the cost centre's (or the personal limit's) own currency; a code that differs from it is refused with 409 currency_mismatch. |  |
| note | string |  |  |
| order_id | string |  |  |
| purchase_request_id | string |  |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/contact-limits
```

** Returns the personal spending limits of contacts. Filter by `contact_id` for the limit of one contact. Every column that is not a JSON field doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/contact-limits
```

** Sets the personal limit of a contact; a contact has at most one. The evaluate operation compares a single spend with `monetary_limit`. The limit is a threshold and is not used up by spending. Without a `currency` it takes the tenant's `default_currency`. A contact without a limit is not restricted. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string |  |  |
| currency | string |  |  |
| metadata | object |  |  |
| monetary_limit | number |  |  |


```http request
DELETE https://api.revenexx.com/v1/cost-centers/contact-limits/{id}
```

** Removes the personal limit for good. The contact is then not restricted by one. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the personal limit. |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/contact-limits/{id}
```

** Returns one personal limit with its amount and currency. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the personal limit. |  |


```http request
PUT https://api.revenexx.com/v1/cost-centers/contact-limits/{id}
```

** Changes the fields the body names, for example a new `monetary_limit`. The next evaluation uses the new value. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the personal limit. |  |
| contact_id | string |  |  |
| currency | string |  |  |
| metadata | object |  |  |
| monetary_limit | number |  |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/cost-centers
```

** Returns the tenant's cost centres, one page at a time, inactive ones included. Every column that is not a JSON field doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. With `punchout_account_code` the page leaves out the centres that punchout session may not book to, and `total` counts only what is left. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |
| punchout_account_code | string | Code of the punchout account the list is read for. Centres a punchout restriction keeps out of reach of that account are left out (and the total counts only what is returned). Omit for the administrative list, which holds nothing back. A value that is not a non-empty string is refused with 400. |  |
| external_id | string | Exact-match filter on the key the system that OWNS the centre knows it by — how an import finds the row it wrote last run instead of opening a second centre and splitting a budget across the two. Unique per tenant, so this answers at most one centre; a centre nobody imported matches nothing. |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/cost-centers
```

** Opens a cost centre for one organisation. `organization_id` is required (400 `organization_required`). Without a `currency` the centre takes the tenant's `default_currency`; without a `budget_type` it is `monetary`. The budget type is chosen here and cannot be changed later. A `monetary` centre needs a budget before anything can be booked to it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| accountable_contact_id | string |  |  |
| active | boolean |  |  |
| budget_type | string |  |  |
| code | string |  |  |
| currency | string |  |  |
| external_id | string | The key this cost centre has in the system that OWNS it — the dimension value an ERP books against, which is rarely the `code` a controller types here. Unique per tenant where it is set, so a repeated import upserts on it instead of matching on a name; a centre opened in the Cockpit carries none and never will. |  |
| external_refs | object | Every OTHER system that knows this cost centre, keyed by system name — a second ERP, the procurement platform a punchout session comes from, the shop this tenant migrated off. `external_id` names the leading system; this is the rest, and the next one costs no column. Answered on read and carrying no query parameter: the store compares such a field as a WHOLE document, so a filter over part of one is refused. Look the centre up by `external_id` and read this off the answer. |  |
| metadata | object |  |  |
| name | string |  |  |
| organization_id | string |  |  |
| source_data | object | What the source said about this cost centre, kept as it said it: `{"system": …, "etag": …, "raw": {…}}`. The `etag` is what a write-back has to send back in `If-Match`, and there is nowhere else to keep it between two runs. `raw` holds the source fields this app does not model — a responsible department, an account range — so an edit here does not silently throw them away. |  |
| source_synced_at | string | When this cost centre was last confirmed against its source. A delta run asks the source for what changed since it, and a controller reads it to see that a feed has gone quiet. An edit made HERE does not touch it — it records when the source was last seen, not when the row changed — so a stale value beside a fresh `updated_at` means somebody is maintaining by hand what the ERP has stopped delivering. |  |


```http request
DELETE https://api.revenexx.com/v1/cost-centers/cost-centers/{id}
```

** Deletes a cost centre that never held a budget, together with its restrictions. A centre with any budget, a discarded one included, is refused with 409 `cost_center_has_budgets`, which lists the budgets in the way; archive that centre instead. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the cost centre. |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/cost-centers/{id}
```

** Returns one cost centre with its currency, its budget type and the totals of its active budgets (`budget_total`, `budget_used`, `budget_remaining`, `budget_utilisation`). An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the cost centre. |  |


```http request
PUT https://api.revenexx.com/v1/cost-centers/cost-centers/{id}
```

** Changes the fields the body names and leaves the rest as they are. A different `budget_type` is refused with 409 `budget_type_immutable`, and a different `currency` with 409 `currency_mismatch` once the centre holds money. The budget totals are calculated and cannot be written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the cost centre. |  |
| accountable_contact_id | string |  |  |
| active | boolean |  |  |
| budget_type | string |  |  |
| code | string |  |  |
| currency | string |  |  |
| external_id | string | The key this cost centre has in the system that OWNS it — the dimension value an ERP books against, which is rarely the `code` a controller types here. Unique per tenant where it is set, so a repeated import upserts on it instead of matching on a name; a centre opened in the Cockpit carries none and never will. |  |
| external_refs | object | Every OTHER system that knows this cost centre, keyed by system name — a second ERP, the procurement platform a punchout session comes from, the shop this tenant migrated off. `external_id` names the leading system; this is the rest, and the next one costs no column. Answered on read and carrying no query parameter: the store compares such a field as a WHOLE document, so a filter over part of one is refused. Look the centre up by `external_id` and read this off the answer. |  |
| metadata | object |  |  |
| name | string |  |  |
| organization_id | string |  |  |
| source_data | object | What the source said about this cost centre, kept as it said it: `{"system": …, "etag": …, "raw": {…}}`. The `etag` is what a write-back has to send back in `If-Match`, and there is nowhere else to keep it between two runs. `raw` holds the source fields this app does not model — a responsible department, an account range — so an edit here does not silently throw them away. |  |
| source_synced_at | string | When this cost centre was last confirmed against its source. A delta run asks the source for what changed since it, and a controller reads it to see that a feed has gone quiet. An edit made HERE does not touch it — it records when the source was last seen, not when the row changed — so a stale value beside a fresh `updated_at` means somebody is maintaining by hand what the ERP has stopped delivering. |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/cost-centers/{id}/archive
```

** Sets the cost centre inactive, so it is no longer offered to buyers. Its budgets and their entries stay as they are. Archiving an archived centre answers with the centre unchanged. To reopen it, update it with `active: true`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the cost centre. |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/cost-centers/{id}/consume
```

** Spends an amount directly against the centre's active budgets, in `sequence` order. Each budget gives what it has left; the last one takes the remainder and may go negative. Every budget touched gets an entry in the budget changes. The call is not idempotent: a repeat spends again. Use the reserve or commit operations for a purchase request or an order. Refused with 409 `tracking_only` for a tracking-only centre and 409 `no_active_budget` when there is nothing to spend from. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the cost centre. |  |
| actor | string |  |  |
| amount | number |  |  |
| currency | string | ISO 4217 code the amount is stated in. Omit to be read in the cost centre's (or the personal limit's) own currency; a code that differs from it is refused with 409 currency_mismatch. |  |
| note | string |  |  |
| order_id | string |  |  |
| purchase_request_id | string |  |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/evaluate
```

** Checks an amount against the budget of a cost centre (`availableBudget`), the personal limit of a contact (`personalLimit`), or both when `conditions` is omitted. `availableBudget` needs a `cost_center_id`. A contact without a limit satisfies `personalLimit`, and a tracking-only centre satisfies `availableBudget`. The answer states facts and approves nothing. A centre the punchout session may not book to is refused with 409 `punchout_restricted`. Nothing is written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| amount | number |  |  |
| conditions | array |  |  |
| contact_id | string |  |  |
| cost_center_id | string |  |  |
| currency | string | ISO 4217 code the amount is stated in. Omit to be read in the cost centre's (or the personal limit's) own currency; a code that differs from it is refused with 409 currency_mismatch. |  |
| punchout_account_code | string | Code of the punchout account the request is made in. Omit outside a punchout session: a cost centre restricted with mode 'only' is then out of reach, and one restricted with 'except' is offered. A value that is not a non-empty string is refused with 400. |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/release
```

** Gives back the budget a cancelled order booked, in full or, with `allocations`, up to an amount per cost centre. Each cancellation has its own `key`: a repeat under the same key gives nothing back again, and a new key can give back what is still booked. A budget whose period has closed gets nothing back and is listed under `skipped`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| allocations | array | Optional: the amount to give back per cost centre, capped at what the order booked there. Omit to give back everything still booked for the order. |  |
| contact_id | string |  |  |
| currency | string | ISO 4217 code the amount is stated in. Omit to be read in the cost centre's (or the personal limit's) own currency; a code that differs from it is refused with 409 currency_mismatch. |  |
| key | string | Idempotency key of this cancellation within the order (e.g. the cancellation id, or cancellation_id:item_id for one item). A repeat under the same key gives nothing back again. |  |
| note | string |  |  |
| order_id | string |  |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/reserve
```

** Holds budget for a purchase request, so the balance already reflects it before there is an order. An allocation that cannot be held refuses the whole call before anything moves. Tracking-only centres are listed under `skipped`. A repeat for the same `purchase_request_id` changes nothing and answers `idempotent: true`. Confirm the reservation when the order is placed, or withdraw it when the request is declined. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| allocations | array |  |  |
| contact_id | string |  |  |
| currency | string | ISO 4217 code the amount is stated in. Omit to be read in the cost centre's (or the personal limit's) own currency; a code that differs from it is refused with 409 currency_mismatch. |  |
| dry_run | boolean | true runs the pre-flight (currency, no active budget, tracking-only centres) and answers as the real call would — same status, skipped and refusal — while writing nothing and claiming no key. The purchase request / order id may then be omitted. |  |
| note | string |  |  |
| purchase_request_id | string |  |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/reserve/adjust
```

** Changes the amount held for a purchase request. `allocations` describes the whole reservation as it should be afterwards: only the difference moves, and a cost centre it does not name is released. A request that holds nothing yet is reserved at the new amounts. A confirmed or withdrawn reservation is refused with 409. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| allocations | array |  |  |
| contact_id | string |  |  |
| currency | string | ISO 4217 code the amount is stated in. Omit to be read in the cost centre's (or the personal limit's) own currency; a code that differs from it is refused with 409 currency_mismatch. |  |
| note | string |  |  |
| purchase_request_id | string |  |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/restrictions
```

** Returns the restrictions that decide who may book to which cost centre, and for what. Filter by `cost_center_id` for the restrictions of one centre. Every column that is not a JSON field doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/restrictions
```

** Restricts a cost centre by `contact`, `role`, `product`, `category`, `catalog` or `punchout`. A centre without restrictions is open to everyone. Restrictions of the same type widen each other, and different types must all match. `parameters` depends on the type: `contact_ids`, `roles`, `product_ids`, `category_ids` or `catalog_ids` as a list, and for `punchout` a `mode` (`only` or `except`) with `account_codes`. An incomplete punchout restriction is refused with 400 `punchout_restriction_invalid`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean |  |  |
| cost_center_id | string |  |  |
| parameters | object |  |  |
| type | string |  |  |


```http request
DELETE https://api.revenexx.com/v1/cost-centers/restrictions/{id}
```

** Removes the restriction for good. The cost centre is then open in that respect, unless another active restriction of the same type remains. Set `active: false` to suspend a restriction instead. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the restriction. |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/restrictions/{id}
```

** Returns one restriction with its type, its parameters and `summary`, a sentence in German that says what it restricts. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the restriction. |  |


```http request
PUT https://api.revenexx.com/v1/cost-centers/restrictions/{id}
```

** Changes the fields the body names. `summary` is written again from the resulting type and parameters. A punchout restriction must still name a `mode` and at least one account code afterwards (400 `punchout_restriction_invalid`). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the restriction. |  |
| active | boolean |  |  |
| cost_center_id | string |  |  |
| parameters | object |  |  |
| type | string |  |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/usable
```

** Answers, for each line, which cost centres a buyer may book it to. Only active centres of the named organisation are considered, a `monetary` centre only when it has an active budget, and every restriction has to match the buyer and the line. `auto_select` names the centre when exactly one is left. The remaining balance is not checked here; use the evaluate operation for that. Nothing is written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string |  |  |
| lines | array |  |  |
| organization_id | string |  |  |
| punchout_account_code | string | Code of the punchout account the request is made in. Omit outside a punchout session: a cost centre restricted with mode 'only' is then out of reach, and one restricted with 'except' is offered. A value that is not a non-empty string is refused with 400. |  |
| roles | array |  |  |


```http request
GET https://api.revenexx.com/v1/cost-centers/vocabularies
```

** Lists the closed value sets this app uses, such as budget types, with their titles. Read one by name for its values. **


```http request
GET https://api.revenexx.com/v1/cost-centers/vocabularies/{name}
```

** Returns every value of one set with its title, in the order a select should offer them. Titles come per locale. An unknown name answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** Which vocabulary to read. The enum is exhaustive; anything else is a 404. |  |


```http request
POST https://api.revenexx.com/v1/cost-centers/withdraw
```

** Releases the reservation of a purchase request and credits what is still held back to the same budgets. A repeat answers `idempotent: true` and credits nothing again. Refused with 409 when the reservation was confirmed (release the order instead) or nothing is reserved, unless `allocations` names only tracking-only centres. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| allocations | array | Optional: the request's allocations (the reserve's shape; an empty array is the same as none, and only cost_center_id is read), used only to classify its cost centres by budget type. A request holding no reservation whose every centre is tracking-only is then settled with nothing written; one naming a monetary centre, or naming none, is refused with 409 as before. Amounts are read from the ledger, never from here. |  |
| currency | string | ISO 4217 code the amount is stated in. Omit to be read in the cost centre's (or the personal limit's) own currency; a code that differs from it is refused with 409 currency_mismatch. |  |
| note | string |  |  |
| purchase_request_id | string |  |  |

