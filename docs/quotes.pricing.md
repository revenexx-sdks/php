# QuotesPricing Service


```http request
POST https://api.revenexx.com/v1/quotes/expire
```

** Moves every quote past its validity to expired. Runs on a schedule and on demand, and is idempotent — a quote already expired is not touched twice. Switching the sweep off does NOT soften the deadline: acceptance past `valid_until` is refused either way. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/quotes/follow-ups/sync
```

** The follow-up backfill. Closes the open task of every decided or expired quote that still names one, and logs a task on the contact for every open quote whose follow-up customers does not know yet — one set before 1.2.0, or one whose task customers could not take at the time. An open task of the quote for that day is reused. Bounded (`limit`, default 25, at most 100 quotes of each kind per call) and idempotent: a settled quote is not selected again, so repeated calls work through the rest. It also closes the task an open quote still holds as a pending close — a follow-up cleared while customers could not close its task. One quote whose task keeps failing holds up no other; a customers app that does not answer, or a run past its time budget (8 s), stops it (`stopped`). The hourly expiry sweep runs it too. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | How many quotes of each kind this call settles at most. Default 25. |  |


```http request
POST https://api.revenexx.com/v1/quotes/items/{id}/remove
```

** Removes one position while its quote is `requested` or `in_review`, and re-totals the quote. The last position stays: a quote with nothing on it is declined or rejected instead. A SALES USER needs `revenexx.quotes.manage` (403 `permission_missing` without it) and reaches only the quotes of the organizations in the data scope the gateway states for that key; any other quote is a 404, and a quote they open names a customer in that scope. They act as the seller, and the trail records them as `rep:<code>`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The position. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/quotes/quotes/{id}/follow-up
```

** Sets or clears `follow_up_at` on an open quote and writes it to the internal trail. The buyer is not told; nothing happens on the day by itself. Where the quote names a contact, the follow-up is also a task with that due date on the contact in customers (`follow_up_event_id`), so the desk works one list of follow-ups and marks each done there. A task of this quote still open for the same day (and the same assignee, when one is named) is reused, so a retry logs nothing new; every other open task of the quote is closed, and a close that fails is named in the trail (`close_failed_event_ids`). Moving the day without an assignee keeps the one the task had. A new task is logged first: when customers refuses or cannot be reached, the quote is left as it was. A contact customers no longer knows keeps the day on the quote alone. Accepting the whole quote, declining, rejecting or expiring it closes the task. A SALES USER needs `revenexx.quotes.manage` (403 `permission_missing` without it) and reaches only the quotes of the organizations in the data scope the gateway states for that key; any other quote is a 404, and a quote they open names a customer in that scope. They act as the seller, and the trail records them as `rep:<code>`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The quote. |  |
| assignee | string | Who does the follow-up — a name or a sales-rep code. Carried onto the task in customers. |  |
| follow_up_at | string | The day, YYYY-MM-DD. `null` clears it. |  |


```http request
POST https://api.revenexx.com/v1/quotes/quotes/{id}/items
```

** Adds one position while the quote is `requested` or `in_review`. The line is the shape a quote's lines always take — the caller names the article (`name`, else `sku`, is required); this app does not read the catalogue. It goes in after the last position and the quote re-totals. A sent quote takes no new position: it changes by pricing it again, which leaves a revision. A SALES USER needs `revenexx.quotes.manage` (403 `permission_missing` without it) and reaches only the quotes of the organizations in the data scope the gateway states for that key; any other quote is a 404, and a quote they open names a customer in that scope. They act as the seller, and the trail records them as `rep:<code>`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The quote. |  |
| configuration | object | What was configured on this line, in the configurator's vocabulary. |  |
| discount_percent | number | A discount on the list price instead of a quoted price. |  |
| external_id | string | The key this position has in the system that owns it. Left out on anything this shop raised itself. |  |
| external_refs | object | Every other system that knows this position, keyed by system name. |  |
| lead_time_days | integer | Quoted delivery time in days. |  |
| list_price | number | The catalogue price per unit. Leave it out for a position that has none — that is what "price on request" is. |  |
| metadata | object | Free-form data carried with the line. |  |
| name | string | What the position is called. Falls back to the SKU. |  |
| position | integer | Sort order. Left out, positions are numbered in steps of ten. |  |
| price_reason | string | Why the price is what it is. |  |
| product_id | string | The catalogue product, when the line names one. |  |
| quantity | number | How many units. 1 when left out. |  |
| quoted_price | number | A negotiated price, when the caller already knows one. Normally set later, by pricing. |  |
| sku | string | The article number. Free text. |  |
| source_data | object | What the source said, kept as it said it: `{"system": …, "etag": …, "raw": {…}}`. The `etag` is what a write-back has to hand back in `If-Match`. |  |
| source_synced_at | string | When this position was last confirmed against its source. |  |
| tax_rate | number | The rate in percent. |  |
| unit | string | The unit the quantity is counted in. |  |


```http request
PATCH https://api.revenexx.com/v1/quotes/quotes/{id}/items/{item_id}
```

** The desk calculating line by line. Sets the quantity, the negotiated price (or the discount on the list price, which moves it), its reason and the lead time of one position, re-totals the line and the quote, and tells nobody: no event, no trail entry, no status change. Allowed while the quote is `requested` or `in_review`; the buyer learns of it when the quote is sent through `POST /quotes/quotes/{id}/price`. A sent quote keeps the figures the buyer holds: it is priced again through that route, which leaves a revision. A key left out keeps what it has; `null` clears it, and a position without a negotiated price counts at its list price. A SALES USER needs `revenexx.quotes.price` (403 `permission_missing` without it) and reaches only the quotes of the organizations in the data scope the gateway states for that key; any other quote is a 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The quote. |  |
| item_id | string | **Required** The position. |  |
| discount_percent | number | The discount on the list price, in percent. Sets the negotiated price to the list price less this share; ignored when `quoted_price` is sent too. `null` clears both. |  |
| effective_discount_percent | number | The same as `discount_percent`, under the name of the discount the position counts at; ignored when `discount_percent` is sent too. |  |
| lead_time_days | integer | Quoted delivery time in days. |  |
| price_reason | string | Why that price. |  |
| quantity | number | How many units the position is for. |  |
| quoted_price | number | The negotiated price per unit, net. `null` falls back to the list price. |  |
| unit_price | number | The same as `quoted_price`, under the name of the price the position counts at; ignored when `quoted_price` is sent too. |  |


```http request
POST https://api.revenexx.com/v1/quotes/quotes/{id}/price
```

** The merchant's side of the desk, and THE designated override point of this app: a tenant whose prices come out of an ERP replaces this one capability at the gateway and keeps everything else. Sets a negotiated price per position, a validity, and the note the customer reads. Re-pricing a quote the buyer has already seen writes a new revision by default, so every round of a negotiation stays readable. A SALES USER needs `revenexx.quotes.price` (403 `permission_missing` without it) and reaches only the quotes of the organizations in the data scope the gateway states for that key; any other quote is a 404. Sending binds the discount limits: no position may be discounted above the tenant's central limit (setting `max_discount_percent`, 422 `discount_above_limit`), whoever sends it. A sales user is held to their own limit from their roles (`discount_percent`, never above the central one; the central one when they have none); above it they need `revenexx.quotes.release`, or a release granted for exactly the positions they send (`POST /quotes/quotes/{id}/release-request`), else 403 `discount_release_required` with the open release in `details.release`. A refused round writes nothing. Sending closes the quote's open releases: the one it went out under is `used`, any other `lapsed`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The quote. |  |
| external_id | string | The key this quote has in the system that owns it. Left out on anything this shop raised itself. |  |
| external_refs | object | Every other system that knows this quote, keyed by system name. |  |
| items | array | The positions to price. A position left out keeps what it has. |  |
| seller_note | string | What the customer reads with the quote. |  |
| sender_country | string | The country the goods are sent from, ISO 3166-1 alpha-2 (DE). It decides what the address lines frozen on this send print in capitals: a destination's capitalised fields when the quote goes abroad, none at home. Omit it and the request's market counts when its code is a country's code (de, at); otherwise nothing but the country line is in capitals. Used to print, never stored. Anything that is not a country's code is a 400. |  |
| shipping_amount | number | Carriage quoted alongside the goods, net. It enters `grand_total` and the first order out of the quote. |  |
| shipping_tax_rate | number | The rate carriage is taxed at, in percent (0–100). |  |
| source_data | object | What the source said, kept as it said it: `{"system": …, "etag": …, "raw": {…}}`. The `etag` is what a write-back has to hand back in `If-Match`. |  |
| source_synced_at | string | When this quote was last confirmed against its source. |  |
| valid_until | string | When the offer stops standing. Left out, the configured default validity is used. |  |


```http request
POST https://api.revenexx.com/v1/quotes/quotes/{id}/review
```

** Claims a request: it moves out of the unattended queue and gets an owner, which is what a sales worklist filters by. A SALES USER needs `revenexx.quotes.price` (403 `permission_missing` without it) and reaches only the quotes of the organizations in the data scope the gateway states for that key; any other quote is a 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The quote. |  |
| contact_id | string | The person, as customers knows them. Null once anonymised. |  |
| created_at | string | When the row was created. Written by the database. |  |
| expires_at | string | Until when the link can be used. |  |
| id_body | string | The row's own id, generated by the database. A caller never sends one. |  |
| issued_count | integer | How often a link was issued for this order and contact; above 1 after an expired link was replaced. |  |
| items | any | Those products as the order named them: `{ product_id, sku, name }`. |  |
| journey_ref | string | The journey step that asked for the link, e.g. `journey:<id>:<step>`. |  |
| locale | string | The language the review is written in, e.g. de-DE. |  |
| market | string | The market code the row belongs to. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| order_id | string | The order, as the orders app knows it. |  |
| order_number | string | The order number, copied for display. |  |
| organization_id | string | The company the review speaks for: the company of the order when the order is the contact's own, else the contact's company, as customers knows it. |  |
| product_ids | any | The products of the order the link asks to review. |  |
| reviewed_count | integer | How many of the products are reviewed. |  |
| state | string | `issued` (open), `used` (every product reviewed) or `expired`. |  |
| updated_at | string | When the row last changed. |  |
| used_at | string | When the last product was reviewed. |  |


```http request
POST https://api.revenexx.com/v1/quotes/quotes/{id}/send-reminder
```

** Announces `quote.expiring` now, with `manual: true`, instead of waiting for the sweep — so whatever mails the expiry warning mails this too — and writes it to the trail the buyer reads. Only for a quote the buyer holds (`quoted`, `partially_accepted`). A SALES USER needs `revenexx.quotes.manage` (403 `permission_missing` without it) and reaches only the quotes of the organizations in the data scope the gateway states for that key; any other quote is a 404, and a quote they open names a customer in that scope. They act as the seller, and the trail records them as `rep:<code>`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The quote. |  |
| data | object | Request body |  |

