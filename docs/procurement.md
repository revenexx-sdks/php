# Procurement Service


```http request
GET https://api.revenexx.com/v1/procurement/approval-rules
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
POST https://api.revenexx.com/v1/procurement/approval-rules
```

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

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
GET https://api.revenexx.com/v1/procurement/approval-rules/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
PUT https://api.revenexx.com/v1/procurement/approval-rules/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |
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

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
GET https://api.revenexx.com/v1/procurement/budget-releases/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
POST https://api.revenexx.com/v1/procurement/budget-releases/{id}/retry
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
POST https://api.revenexx.com/v1/procurement/budget-releases/{id}/settle
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |
| note | string | Required free-text reason, kept on the record. |  |


```http request
GET https://api.revenexx.com/v1/procurement/direct-orders
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
GET https://api.revenexx.com/v1/procurement/direct-orders/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
POST https://api.revenexx.com/v1/procurement/direct-orders/{id}/commit
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
POST https://api.revenexx.com/v1/procurement/direct-orders/{id}/settle
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |
| note | string | Required free-text reason, kept on the record. |  |


```http request
GET https://api.revenexx.com/v1/procurement/open-request-items
```

** The lines of purchase requests still going somewhere — waiting, or approved and not yet ordered — that name one product. Asked before a product is deleted for good (RAD-247): a request that names it would become an order line pointing at nothing. `status` widens or narrows which request states count. Each line carries its request's `request_number` and `request_status`; lines are ordered by request number, then position. Not narrowed for a storefront contact, like every read address here. **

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

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
GET https://api.revenexx.com/v1/procurement/pending-approvals/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
POST https://api.revenexx.com/v1/procurement/pending-approvals/{id}/approve
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |
| reason | string | Free-text note (decline/cancel reason, approval remark). |  |


```http request
POST https://api.revenexx.com/v1/procurement/pending-approvals/{id}/decline
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |
| reason | string | Free-text note (decline/cancel reason, approval remark). |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-request-events
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as 'column.asc' | 'column.desc', e.g. 'created_at.desc'. |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-request-events/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-request-items
```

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

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| configuration | object |  |  |
| cost_center | string |  |  |
| external_id | string | The key this purchase request line has in the system that OWNS or mirrors it — rarely this app's own number. Unique per tenant where it is set (a second purchase request line with the same key is a 409), so a repeated import finds the row it wrote instead of opening another; `?external_id=` on the list is how it finds it. Not `external_ref`, which is the readable document number. Writable in every state of the request: it describes the purchase request line, not the spend. |  |
| external_refs | object | Every OTHER system that knows this purchase request line, keyed by system name. `external_id` names the leading system; this is the rest, and the next one costs no column. Answered on read and carrying no query parameter: the store compares such a field as a WHOLE document, so a filter over part of one is refused. Look the row up by `external_id` and read this off the answer. |  |
| line_total | number |  |  |
| metadata | object |  |  |
| name | string |  |  |
| position | integer |  |  |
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

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-request-items/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
PUT https://api.revenexx.com/v1/procurement/purchase-request-items/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |
| configuration | object |  |  |
| cost_center | string |  |  |
| external_id | string | The key this purchase request line has in the system that OWNS or mirrors it — rarely this app's own number. Unique per tenant where it is set (a second purchase request line with the same key is a 409), so a repeated import finds the row it wrote instead of opening another; `?external_id=` on the list is how it finds it. Not `external_ref`, which is the readable document number. Writable in every state of the request: it describes the purchase request line, not the spend. |  |
| external_refs | object | Every OTHER system that knows this purchase request line, keyed by system name. `external_id` names the leading system; this is the rest, and the next one costs no column. Answered on read and carrying no query parameter: the store compares such a field as a WHOLE document, so a filter over part of one is refused. Look the row up by `external_id` and read this off the answer. |  |
| line_total | number |  |  |
| metadata | object |  |  |
| name | string |  |  |
| position | integer |  |  |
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

** What the Cockpit's CSV import of purchase requests calls (RAD-433). Each row finds a request by the first of `id`, `number`, `external_id` it carries and is held to every rule of the correction address: the state columns and their stamps, what the request was submitted for, the settled spend of a decided request and the addresses of an ordered one are refused with that address's codes. A row whose key names no request fails with `request_not_found` (a purchase request is created by submitting a cart, where its rules, approvals and budget are decided), unless the run sends `unmatched: "history"`: then it is taken over as a request that ended in another system — ordered, declined or cancelled, with its own number, stamps and totals, marked `imported_at` — and nothing a submission or a decision does follows (no budget, no approval, no order, no announcement). A row that says what is stored is `unchanged`. One row per request per batch (`duplicate_in_batch`). 1 to 100 rows per call (400 `batch_too_large` / `invalid_batch`); rows the call has no time left for are answered `not_processed`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| dry_run | boolean | True: answer what would happen, write nothing. |  |
| rows | array | The rows, answered in this order. A row is an object of purchase-request columns as a file carries them: an empty cell keeps the stored value, a jsonb column is its JSON text, a boolean is true or false. A column the request has not got fails the row (unknown_field); `updated_at` is ignored. |  |
| unmatched | string | What a row whose key names no request does. reject: it fails with request_not_found. history: it is taken over as a request that ended in another system — status ordered, declined or cancelled, its number required — written with its own number, stamps and totals and marked imported_at. A request from history reserves no budget, opens no approval, places no order, announces nothing, and the reconciliation sweep passes it by. | reject |


```http request
DELETE https://api.revenexx.com/v1/procurement/purchase-requests/{id}
```

** Removes a request that holds no lines and no approvals — one nothing was submitted, reserved or signed for (RAD-427). A request with lines or approvals is refused with 409 `request_has_lines` / `request_has_approvals`, `details: { lines, approvals }`: cancel it instead. Answers `{ deleted: true, id }`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
GET https://api.revenexx.com/v1/procurement/purchase-requests/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
PUT https://api.revenexx.com/v1/procurement/purchase-requests/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |
| billing_address | object | An address of the platform address type (customers, https://schemas.revenexx.com/apps/customers/address/). The old flat shape (street, zip, city, country, …) and the storefront shape (companyName, contactName, postalCode, id) are accepted and stored as the type; an `id` becomes `source_address_id`; an invalid address is refused (400) naming the field. From submission on it carries `formatted` (the lines as printed) and `source_address_id`. Reads answer the type plus the old flat keys derived from it, until the storefront moves. Not correctable once the request is ordered (409). |  |
| budget_basis | string |  |  |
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

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |
| reason | string | Free-text note (decline/cancel reason, approval remark). |  |


```http request
POST https://api.revenexx.com/v1/procurement/purchase-requests/{id}/cancel
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |
| reason | string | Free-text note (decline/cancel reason, approval remark). |  |


```http request
POST https://api.revenexx.com/v1/procurement/purchase-requests/{id}/order
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required**  |  |


```http request
POST https://api.revenexx.com/v1/procurement/reconcile
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Records examined per status (default 50, max 200). |  |


```http request
POST https://api.revenexx.com/v1/procurement/submit
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| billing_address | object | An address of the platform address type (customers, https://schemas.revenexx.com/apps/customers/address/). The old flat shape (street, zip, city, country, …) and the storefront shape (companyName, contactName, postalCode, id) are accepted and stored as the type; an `id` becomes `source_address_id`; an invalid address is refused (400) naming the field. From submission on it carries `formatted` (the lines as printed) and `source_address_id`. Reads answer the type plus the old flat keys derived from it, until the storefront moves. Not correctable once the request is ordered (409). |  |
| buyer | object |  |  |
| cart_id | string | Idempotency key — a re-submit for the same cart returns the existing PR/Order; a cart whose request was declined or cancelled is refused (409). |  |
| channel_id | string |  |  |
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
| user_data | object |  |  |


```http request
POST https://api.revenexx.com/v1/procurement/submit-cart
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| cart_id | string | The cart to check out. It must be active (409 `cart_not_active` otherwise); a re-submit answers the order or request already made for it. |  |
| cost_center_id | string | The cost centre every line books to. A cart line names none, so without one no budget moves. |  |
| customer_order_number | string |  |  |


```http request
GET https://api.revenexx.com/v1/procurement/vocabularies
```


```http request
GET https://api.revenexx.com/v1/procurement/vocabularies/{name}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** Which vocabulary to read — the part after the dot in `procurement.<name>`. |  |

