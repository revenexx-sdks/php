# Procurement Service


```http request
GET https://api.revenexx.com/v1/procurement/approval-rules
```

** Returns the approval rules, inactive ones included, one page at a time. Every column doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
POST https://api.revenexx.com/v1/procurement/approval-rules
```

** Adds an approval rule that applies from the next checkout submission. A rule without `cost_center_id` applies to every cart; with one, only to carts that book to that cost centre. An `approver_type` of `role` needs `approver_role`, and `contact` needs `approver_contact_id` (400 `approver_missing`). A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean |  |  |
| approver_contact_id | string |  |  |
| approver_role | string |  |  |
| approver_type | string |  |  |
| condition | string |  |  |
| condition_parameters | object |  |  |
| cost_center_id | string |  |  |
| effect | string |  |  |
| effect_parameters | object |  |  |
| metadata | object |  |  |
| name | string |  |  |
| sequence | integer |  |  |
| show_condition | boolean |  |  |


```http request
DELETE https://api.revenexx.com/v1/procurement/approval-rules/{id}
```

** Removes the rule for good. Approvals it already created stay as they are. Set `active: false` to switch a rule off instead. An unknown id answers 404. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the approval rule. |  |


```http request
GET https://api.revenexx.com/v1/procurement/approval-rules/{id}
```

** Returns one approval rule with its condition, effect and approver. An unknown id answers 404. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the approval rule. |  |


```http request
PUT https://api.revenexx.com/v1/procurement/approval-rules/{id}
```

** Changes the fields the body names. The rule that results must still name the approver its `approver_type` needs (400 `approver_missing`). Approvals already created keep their approver. An unknown id answers 404. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the approval rule. |  |
| active | boolean |  |  |
| approver_contact_id | string |  |  |
| approver_role | string |  |  |
| approver_type | string |  |  |
| condition | string |  |  |
| condition_parameters | object |  |  |
| cost_center_id | string |  |  |
| effect | string |  |  |
| effect_parameters | object |  |  |
| metadata | object |  |  |
| name | string |  |  |
| sequence | integer |  |  |
| show_condition | boolean |  |  |


```http request
GET https://api.revenexx.com/v1/procurement/budget-releases
```

** Returns the records of budget given back for cancelled or returned orders, with their state. Every column doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
GET https://api.revenexx.com/v1/procurement/budget-releases/{id}
```

** Returns one budget release with its order, scope, state and what was released or skipped. An unknown id answers 404. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the budget release. |  |


```http request
POST https://api.revenexx.com/v1/procurement/budget-releases/{id}/retry
```

** Tries again to give the budget back. Only a `pending` or `refused` record is accepted (409). The record in the answer shows the result: `released`, `skipped`, `refused`, or `pending` when the order's budget is not booked yet or the call failed for a passing reason. An unknown id answers 404. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the budget release. |  |


```http request
POST https://api.revenexx.com/v1/procurement/budget-releases/{id}/settle
```

** Closes a `refused` release by hand, so the budget stays booked. `note` is required (400). Any other state is refused with 409. An acting contact needs `revenexx.customers.organizations.manage` (403); a call acting for no contact is accepted. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the budget release. |  |
| note | string | Required free-text reason, kept on the record. |  |


```http request
GET https://api.revenexx.com/v1/procurement/direct-orders
```

** Returns the records of checkouts that became an order without approval, with the state of their budget booking. Every column doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
GET https://api.revenexx.com/v1/procurement/direct-orders/{id}
```

** Returns one direct order record with its cart, order, amount and booking state. An unknown id answers 404. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the direct order record, not of the order. |  |


```http request
POST https://api.revenexx.com/v1/procurement/direct-orders/{id}/commit
```

** Books the budget again, with the amounts recorded at checkout. Only a `commit_pending` or `commit_refused` record is accepted (409). A failure still answers 200, with `budget_pending: true` and the reason in `budget_error`. An unknown id answers 404. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the direct order record, not of the order. |  |


```http request
POST https://api.revenexx.com/v1/procurement/direct-orders/{id}/settle
```

** Closes a `commit_refused` record by hand, so its budget is never booked. `note` is required (400). Any other state is refused with 409. An acting contact needs `revenexx.customers.organizations.manage` (403); a call acting for no contact is accepted. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the direct order record, not of the order. |  |
| note | string | Required free-text reason, kept on the record. |  |


```http request
GET https://api.revenexx.com/v1/procurement/open-request-items
```

** The lines of purchase requests still going somewhere — waiting, or approved and not yet ordered — that name one product. Asked before a product is deleted for good (RAD-247): a request that names it would become an order line pointing at nothing. `status` widens or narrows which request states count. Each line carries its request's `request_number` and `request_status`; lines are ordered by request number, then position. Not narrowed for a storefront contact, like every read address here. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| product_id | string | **Required** The product whose open request lines to list. Required; 400 without it or when it is not a uuid. |  |
| status | string | Purchase-request states separated by commas (default `pending,approved`); one of pending, approved, ordered, declined, cancelled each, 400 otherwise. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |


```http request
GET https://api.revenexx.com/v1/procurement/pending-approvals
```

** Returns approvals in every state, not only open ones. Filter by `status=pending` for those still open, or `purchase_request_id` for those of one request. A buyer's own call is answered with their company's approvals, or with those naming them when it filters by their own `approver_contact_id`. Every column doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
GET https://api.revenexx.com/v1/procurement/pending-approvals/{id}
```

** Returns one approval with its approver, state and, once decided, who decided it and why. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the approval. |  |


```http request
POST https://api.revenexx.com/v1/procurement/pending-approvals/{id}/approve
```

** Approves one layer for the acting contact, who must hold `revenexx.orders.approve` and be the contact or role the approval names, if it names one (403). With separation of duties switched on, the requester is refused with 403 `separation_of_duties`. Refused with 409 when the approval or request is already decided, or an earlier layer of the same cost centre is open. The last approval marks the request `approved`, then places the order and confirms the budget. If the order cannot be placed yet, the answer carries `order_pending: true`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the approval. |  |
| reason | string | Free-text note (decline/cancel reason, approval remark). |  |


```http request
POST https://api.revenexx.com/v1/procurement/pending-approvals/{id}/decline
```

** Declines the request as a whole for the acting contact, who must hold `revenexx.orders.approve` and be the contact or role this approval names, if it names one (403). Every other open approval is cancelled and the budget reservation is withdrawn. Refused with 409 when the approval or request is already decided, or an earlier layer of the same cost centre is open. If the budget cannot be released yet, the answer carries `budget_pending: true`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the approval. |  |
| reason | string | Free-text note (decline/cancel reason, approval remark). |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-request-events
```

** Returns the recorded outcomes of purchase requests, such as requested, approved or ordered, one page at a time. Filter by `purchase_request_id` to follow one request; a buyer's own call must (400 `purchase_request_required`). The app writes them; callers only read. Every column doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-request-events/{id}
```

** Returns one recorded outcome with its name, acting party and a snapshot of the request. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the outcome record. |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-request-items
```

** Returns lines of purchase requests, one page at a time. Filter by `purchase_request_id` for the lines of one request; a buyer's own call must (400 `purchase_request_required`). Every column doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |
| external_id | string | Exact-match filter on the key the system that owns or mirrors the purchase request line knows it by — how an import finds the row it wrote last run instead of opening a second one. Unique per tenant, so this answers at most one purchase request line; one nobody imported matches nothing. |  |


```http request
POST https://api.revenexx.com/v1/procurement/purchase-request-items
```

** Adds a line to a `pending` request; any other state is refused with 409 `request_settled`. The budget reservation is moved first, and a refusal there leaves the request unchanged. The request's `item_count` and totals are then calculated again. Send `line_total` and `tax_amount`: they are not calculated for the stored line. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| configuration | object |  |  |
| cost_center | string |  |  |
| external_id | string | The key this purchase request line has in the system that OWNS or mirrors it — rarely this app's own number. Unique per tenant where it is set (a second purchase request line with the same key is a 409), so a repeated import finds the row it wrote instead of opening another; `?external_id=` on the list is how it finds it. Not `external_ref`, which is the readable document number. Writable in every state of the request: it describes the purchase request line, not the spend. |  |
| external_refs | object | Every OTHER system that knows this purchase request line, keyed by system name. `external_id` names the leading system; this is the rest, and the next one costs no column. Answered on read and carrying no query parameter: the store compares such a field as a WHOLE document, so a filter over part of one is refused. Look the row up by `external_id` and read this off the answer. |  |
| line_total | number | What the line costs, net: its quantity at its unit price. A total written beside them is taken as far as the rounding of the unit price explains the difference, and not read otherwise. |  |
| metadata | object |  |  |
| name | string |  |  |
| position | integer | The number the line stands at on the request and on its order. A line added without one stands after the last. The orders app refuses two lines at one number, so lines that share one are told apart when the request is approved, unless a discount or a charge is put on that number. |  |
| position_text | string |  |  |
| product | object |  |  |
| product_id | string |  |  |
| purchase_request_id | string |  |  |
| quantity | number |  |  |
| sku | string |  |  |
| source_data | object | What the source said about this purchase request line, kept as it said it: `{"system": …, "etag": …, "raw": {…}}`. The `etag` is what a write-back has to send back in `If-Match`; `raw` holds the source fields this app does not model, so a correction here does not throw them away. Replaced wholesale, never merged. |  |
| source_synced_at | string | When this purchase request line was last confirmed against its source. A delta run asks the source for what changed since it. An edit made HERE does not touch it — it records when the source was last seen, not when the row changed. |  |
| tax_amount | number |  |  |
| tax_rate | number |  |  |
| type | string |  |  |
| unit | string |  |  |
| unit_price | number |  |  |
| user_data | object |  |  |


```http request
DELETE https://api.revenexx.com/v1/procurement/purchase-request-items/{id}
```

** Removes a line from a `pending` request and recalculates the request's totals; any other state is refused with 409 `request_settled`. The budget reservation is reduced to what the remaining lines book. Removing the last amount booked to a cost centre releases the whole reservation, and the request cannot reserve again (409). An unknown id answers 404. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the purchase request line. |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-request-items/{id}
```

** Returns one purchase request line. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the purchase request line. |  |


```http request
PUT https://api.revenexx.com/v1/procurement/purchase-request-items/{id}
```

** Changes the fields the body names on a line of a `pending` request, then moves the budget reservation and recalculates the request's totals. A line counts with its stored `line_total` and `tax_amount`, so send new ones when the quantity, price or tax rate changes. A decided request accepts only origin fields (409 `request_settled`). Moving a line to another request is refused with 400 `line_request_fixed`. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the purchase request line. |  |
| configuration | object |  |  |
| cost_center | string |  |  |
| external_id | string | The key this purchase request line has in the system that OWNS or mirrors it — rarely this app's own number. Unique per tenant where it is set (a second purchase request line with the same key is a 409), so a repeated import finds the row it wrote instead of opening another; `?external_id=` on the list is how it finds it. Not `external_ref`, which is the readable document number. Writable in every state of the request: it describes the purchase request line, not the spend. |  |
| external_refs | object | Every OTHER system that knows this purchase request line, keyed by system name. `external_id` names the leading system; this is the rest, and the next one costs no column. Answered on read and carrying no query parameter: the store compares such a field as a WHOLE document, so a filter over part of one is refused. Look the row up by `external_id` and read this off the answer. |  |
| line_total | number | What the line costs, net: its quantity at its unit price. A total written beside them is taken as far as the rounding of the unit price explains the difference, and not read otherwise. |  |
| metadata | object |  |  |
| name | string |  |  |
| position | integer | The number the line stands at on the request and on its order. A line added without one stands after the last. The orders app refuses two lines at one number, so lines that share one are told apart when the request is approved, unless a discount or a charge is put on that number. |  |
| position_text | string |  |  |
| product | object |  |  |
| product_id | string |  |  |
| purchase_request_id | string |  |  |
| quantity | number |  |  |
| sku | string |  |  |
| source_data | object | What the source said about this purchase request line, kept as it said it: `{"system": …, "etag": …, "raw": {…}}`. The `etag` is what a write-back has to send back in `If-Match`; `raw` holds the source fields this app does not model, so a correction here does not throw them away. Replaced wholesale, never merged. |  |
| source_synced_at | string | When this purchase request line was last confirmed against its source. A delta run asks the source for what changed since it. An edit made HERE does not touch it — it records when the source was last seen, not when the row changed. |  |
| tax_amount | number |  |  |
| tax_rate | number |  |  |
| type | string |  |  |
| unit | string |  |  |
| unit_price | number |  |  |
| user_data | object |  |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-requests
```

** Returns the tenant's purchase requests, one page at a time, in every state. A buyer's own call is answered with their company's requests only; a filter naming another company is refused with 400 `buyer_mismatch`. Every column doubles as an exact-match query filter; an unknown query key is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |
| external_id | string | Exact-match filter on the key the system that owns or mirrors the purchase request knows it by — how an import finds the row it wrote last run instead of opening a second one. Unique per tenant, so this answers at most one purchase request; one nobody imported matches nothing. |  |


```http request
POST https://api.revenexx.com/v1/procurement/purchase-requests/import
```

** What the Cockpit's CSV import of purchase requests calls (RAD-433). Each row finds a request by the first of `id`, `number`, `external_id` it carries and is held to every rule of the correction address: the state columns and their stamps, what the request was submitted for, the settled spend of a decided request and the addresses of an ordered one are refused with that address's codes. A row whose key names no request fails with `request_not_found` (a purchase request is created by submitting a cart, where its rules, approvals and budget are decided), unless the run sends `unmatched: "history"`: then it is taken over as a request that ended in another system — ordered, declined or cancelled, with its own number, stamps and totals, marked `imported_at` — and nothing a submission or a decision does follows (no budget, no approval, no order, no announcement). A row that says what is stored is `unchanged`. One row per request per batch (`duplicate_in_batch`). 1 to 100 rows per call (400 `batch_too_large` / `invalid_batch`); rows the call has no time left for are answered `not_processed`. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| dry_run | boolean | True: answer what would happen, write nothing. |  |
| rows | array | The rows, answered in this order. A row is an object of purchase-request columns as a file carries them: an empty cell keeps the stored value, a jsonb column is its JSON text, a boolean is true or false. A column the request has not got fails the row (unknown_field); `updated_at` is ignored. |  |
| unmatched | string | What a row whose key names no request does. reject: it fails with request_not_found. history: it is taken over as a request that ended in another system — status ordered, declined or cancelled, its number required — written with its own number, stamps and totals and marked imported_at. A request from history reserves no budget, opens no approval, places no order, announces nothing, and the reconciliation sweep passes it by. | reject |


```http request
DELETE https://api.revenexx.com/v1/procurement/purchase-requests/{id}
```

** Removes a request that holds no lines and no approvals — one nothing was submitted, reserved or signed for (RAD-427). A request with lines or approvals is refused with 409 `request_has_lines` / `request_has_approvals`, `details: { lines, approvals }`: cancel it instead. Answers `{ deleted: true, id }`. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the purchase request. |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-requests/{id}
```

** Returns one purchase request with its state, totals and address snapshots. Its lines and approvals are separate lists, filtered by `purchase_request_id`. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the purchase request. |  |


```http request
PUT https://api.revenexx.com/v1/procurement/purchase-requests/{id}
```

** Corrects a stored request and moves no budget. While it is `pending`, spend fields can be corrected; afterwards only references, snapshots, notes and origin fields (409 `request_settled`), and no addresses once it is `ordered` (409 `address_handed_over`). State fields are refused with 400 `lifecycle_column`, and what the request was submitted with with 400 `submission_column`. A field sent exactly as stored is ignored. An unknown id answers 404. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the purchase request. |  |
| billing_address | object | An address of the platform address type (customers, https://schemas.revenexx.com/apps/customers/address/). The old flat shape (street, zip, city, country, …) and the storefront shape (companyName, contactName, postalCode, id) are accepted and stored as the type; an `id` becomes `source_address_id`; an invalid address is refused (400) naming the field. From submission on it carries `formatted` (the lines as printed) and `source_address_id`. Reads answer the type plus the old flat keys derived from it, until the storefront moves. Not correctable once the request is ordered (409). |  |
| budget_basis | string | What its budget is booked at: `discounted` is the goods after their promotions, `with_charges` those and the charges the company pays on top. Null on one submitted before promotions were kept, which is booked at its list price. |  |
| buyer | object |  |  |
| cart_id | string |  |  |
| channel_id | string |  |  |
| contact_id | string |  |  |
| currency | string |  |  |
| customer_order_number | string |  |  |
| discount_includes_zero_rated | boolean |  |  |
| discounts | object |  |  |
| external_id | string | The key this purchase request has in the system that OWNS or mirrors it — rarely this app's own number. Unique per tenant where it is set (a second purchase request with the same key is a 409), so a repeated import finds the row it wrote instead of opening another; `?external_id=` on the list is how it finds it. Not `external_ref`, which is the readable document number. Writable in every state of the request: it describes the purchase request, not the spend. |  |
| external_ref | string |  |  |
| external_refs | object | Every OTHER system that knows this purchase request, keyed by system name. `external_id` names the leading system; this is the rest, and the next one costs no column. Answered on read and carrying no query parameter: the store compares such a field as a WHOLE document, so a filter over part of one is refused. Look the row up by `external_id` and read this off the answer. |  |
| grand_total | number |  |  |
| imported_at | string |  |  |
| item_count | integer |  |  |
| metadata | object |  |  |
| number | string |  |  |
| organization_id | string |  |  |
| payment | object |  |  |
| sender_country | string | The country the goods are sent from, ISO 3166-1 alpha-2 (DE). It decides what the frozen address lines print in capitals: a destination's capitalised fields when the request goes abroad, none at home. Omit it and the sender country the request was submitted for counts (for a request stored without one, the market's). Used to print, not stored. Anything that is not a country's code is a 400. |  |
| shipping | object |  |  |
| shipping_address | object | An address of the platform address type (customers, https://schemas.revenexx.com/apps/customers/address/). The old flat shape (street, zip, city, country, …) and the storefront shape (companyName, contactName, postalCode, id) are accepted and stored as the type; an `id` becomes `source_address_id`; an invalid address is refused (400) naming the field. From submission on it carries `formatted` (the lines as printed) and `source_address_id`. Reads answer the type plus the old flat keys derived from it, until the storefront moves. Not correctable once the request is ordered (409). |  |
| shipping_total | number |  |  |
| source_data | object | What the source said about this purchase request, kept as it said it: `{"system": …, "etag": …, "raw": {…}}`. The `etag` is what a write-back has to send back in `If-Match`; `raw` holds the source fields this app does not model, so a correction here does not throw them away. Replaced wholesale, never merged. |  |
| source_synced_at | string | When this purchase request was last confirmed against its source. A delta run asks the source for what changed since it. An edit made HERE does not touch it — it records when the source was last seen, not when the row changed. |  |
| subtotal | number |  |  |
| tax_total | number |  |  |
| user_data | object |  |  |


```http request
POST https://api.revenexx.com/v1/procurement/purchase-requests/{id}/approve
```

** Approves all open layers of a `pending` request at once, then places the order. A contact needs `revenexx.customers.organizations.manage` and `revenexx.orders.approve` (403); a call acting for no contact is accepted. With separation of duties switched on, the requester is refused with 403 `separation_of_duties`. A request that is not `pending` is refused with 409. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the purchase request. |  |
| reason | string | Free-text note (decline/cancel reason, approval remark). |  |


```http request
POST https://api.revenexx.com/v1/procurement/purchase-requests/{id}/cancel
```

** Cancels a `pending` request, closes its open approvals and withdraws its budget reservation; any other state is refused with 409. A contact may cancel their own request, or any request with `revenexx.customers.organizations.manage` (403). A call acting for no contact is accepted. If the budget cannot be released yet, the answer carries `budget_pending: true`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the purchase request. |  |
| reason | string | Free-text note (decline/cancel reason, approval remark). |  |


```http request
POST https://api.revenexx.com/v1/procurement/purchase-requests/{id}/order
```

** Places the order for an `approved` request and confirms its budget, for use when this did not finish at approval. It does not place a second order, and an `ordered` request is answered again. While the order waits for its own approval, the answer carries `order_pending: true`. An order called off before it was placed cancels the request. A `pending`, `declined` or `cancelled` request is refused with 409. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** Id of the purchase request. |  |


```http request
POST https://api.revenexx.com/v1/procurement/reconcile
```

** Finishes what earlier calls left open: orders for approved requests, budget withdrawals and commits, missing outcome records and budget releases. It also looks for cancelled and returned orders whose budget is due back. It handles up to `limit` records per state and lists failures in `failed` without stopping. It runs hourly by itself, so a call is needed only to run it early. A buyer's own call is refused with 403 `buyer_not_permitted`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | How many records of one status are read at a time (default 50, max 200). Of what is still to be finished that is one pass, and the next one goes on. Requests that changed within the last week are read to the end, up to 1000 per status. |  |


```http request
POST https://api.revenexx.com/v1/procurement/submit
```

** Checks a cart against the approval rules and answers 201 with either an order or a purchase request with its approvals. It answers 409 when a rule blocks the cart (`prevent`), a cost centre has no active budget (`no_budget`), currencies differ (`currency_mismatch`) or the cart's request was declined or cancelled (`decided`). A repeat for the same `cart_id` answers 200 and finishes what is missing. When the budget cannot be moved after creation, the answer carries `budget_pending: true`. A refusal by another app is answered with 502. A buyer submits for themselves: a body naming somebody else is refused with 400 `buyer_mismatch`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| billing_address | object | An address of the platform address type (customers, https://schemas.revenexx.com/apps/customers/address/). The old flat shape (street, zip, city, country, …) and the storefront shape (companyName, contactName, postalCode, id) are accepted and stored as the type; an `id` becomes `source_address_id`; an invalid address is refused (400) naming the field. From submission on it carries `formatted` (the lines as printed) and `source_address_id`. Reads answer the type plus the old flat keys derived from it, until the storefront moves. Not correctable once the request is ordered (409). |  |
| buyer | object |  |  |
| cart_id | string | Idempotency key — a re-submit for the same cart returns the existing PR/Order; a cart whose request was declined or cancelled is refused (409). |  |
| channel_id | string |  |  |
| charges | array | What apps added to the cart, each as orders takes it: `code`, `provider`, `label`, a net `amount` and its `tax_rate`, and for one on a line `line_position`, the line's 1-based place in `items`. Handed to the order; a purchase request keeps them and states the booked ones in its totals. They move no budget. |  |
| contact_id | string |  |  |
| currency | string | ISO 4217 code the line amounts are stated in. It travels with every question and every movement put to cost-centers; a cost centre or personal limit holding another currency refuses the submission (409, outcome `currency_mismatch`). Omit to be read in the record's own currency. |  |
| customer_order_number | string |  |  |
| external_ref | string |  |  |
| items | array |  |  |
| metadata | object |  |  |
| organization_id | string |  |  |
| payment | object |  |  |
| sender_country | string | The country the goods are sent from, ISO 3166-1 alpha-2 (DE). It decides what the frozen address lines print in capitals: a destination's capitalised fields when the request goes abroad, none at home. Omit it and the market's ship-from country counts, else the market code when it is a country's code (de, at); otherwise nothing but the country line is in capitals. Stored on the request as what it was submitted for, with the market; the order an approval places is handed it and placed in that market. Anything that is not a country's code is a 400. |  |
| shipping | object |  |  |
| shipping_address | object | An address of the platform address type (customers, https://schemas.revenexx.com/apps/customers/address/). The old flat shape (street, zip, city, country, …) and the storefront shape (companyName, contactName, postalCode, id) are accepted and stored as the type; an `id` becomes `source_address_id`; an invalid address is refused (400) naming the field. From submission on it carries `formatted` (the lines as printed) and `source_address_id`. Reads answer the type plus the old flat keys derived from it, until the storefront moves. Not correctable once the request is ordered (409). |  |
| surcharges | array | What a promotion adds to the order, each as orders takes it: `promotion_id`, `promotion_name`, a net `amount` and its `tax_rate`. Handed to the order; a purchase request keeps them and states them in its totals. They move no budget. |  |
| user_data | object |  |  |


```http request
POST https://api.revenexx.com/v1/procurement/submit-cart
```

** The checkout that takes no amounts. Staff and integrations name a cart: it is read from carts and decided as /procurement/submit decides it. A buyer's app names the calculation the orders app worked out for it. The approval rules and the budgets are held against that calculation: the goods after promotions, and the charges the company pays, its ERP's own included. What nothing holds is ordered from the calculation at once (`direct`). What a rule holds, what the buyer may not order alone, and a purchase whose price is provisional in a shop with approval rules becomes a purchase request that keeps the whole calculation (`approval`), and is ordered from it once it is approved. One purchase leads to one order or one request. A client that got no answer hands the same calculation in again and is told what became of it, by 200 instead of 201. What the orders app refuses is answered with its status, `code`, `message` and `details`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| calculation_id | string | The calculation of the purchase, as the orders app answered it. It holds for some minutes; one that ran out is worked out again, and only another total is refused (409 `total_changed`). The same purchase handed in again is answered with what it became. |  |
| cart_id | string | The cart to check out, for staff and integrations. It must be active (409 `cart_not_active` otherwise); a re-submit answers the order or request already made for it. A buyer who names one is refused (400 `calculation_required`). |  |
| cost_center_id | string | The cost centre lines book to. A cart line names none, so for a cart that is every line. For a calculation it is every line without a centre of its own, and it has to be one of the buyer's company that is in use (400 `unknown_cost_center`). |  |
| customer_order_number | string | The buyer's own order number. |  |
| metadata | object | With a `calculation_id` only: free-form data, carried to the order. |  |
| placed_by_rep | string | With a `calculation_id` only: the code of the sales rep the purchase is made through. The orders app decides who may name one. |  |
| user_data | object | With a `calculation_id` only: free-form data of the ordering side, carried to the order. |  |


```http request
GET https://api.revenexx.com/v1/procurement/vocabularies
```

** Returns the names and titles of the closed value sets this app uses, without their values. Read one by name for its values. **


```http request
GET https://api.revenexx.com/v1/procurement/vocabularies/{name}
```

** Returns every value of one set with its title and badge tone, in the order a select should offer them. An unknown name answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** Which vocabulary to read — the part after the dot in `procurement.<name>`. |  |

