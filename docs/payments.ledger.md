# PaymentsLedger Service


```http request
GET https://api.revenexx.com/v1/payments
```

** The ledger, paged and filtered — the Payments screen, the reconciliation query and the way an order or a cart finds out what has been paid against it. Every column of the entity is an exact-match filter, which is what makes it useful: `?cart_id=` and `?contact_id=` are indexed, `?status=authorized&kind=self_managed` is the awaiting-payment queue the dunning scan classifies, and `?order_ref=` is the only way to resolve a payment by its external reference. Rows come back in the database's own order, so a newest-first list needs `?order=created_at.desc`. `error_message` is answered from the failure taxonomy rather than echoed out of the column, so what a driver or a PSP actually wrote is never serialized here. On a buyer's own call the list holds that buyer's payments only, and a `contact_id` naming anyone else answers 400 `buyer_mismatch`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. Anything else is refused with 400. |  |
| cart_id | string | The cart a payment pays for. Indexed. |  |
| contact_id | string | The paying customer contact. Indexed. |  |
| order_id | string | The order a payment is for, as the orders app knows it. Indexed — this is how an order finds what has been paid against it. |  |
| organization_id | string | The buyer's organization, projected from the order when the payment was created. Indexed — one customer's payments across every order. |  |
| status | string | Restrict to one lifecycle state. Indexed. |  |
| order_ref | string | Exact external order reference. |  |
| method_code | string | Exact code of the method the payment was made with. |  |
| kind | string | Restrict to self-managed or PSP-backed payments. |  |
| provider | string | Exact PSP code. |  |
| dunning_stage | string | Restrict to one dunning stage — what the daily scan wrote. |  |
| idempotency_key | string | Exact idempotency key. Unique per tenant, so this answers at most one row. |  |
| external_id | string | Exact key of the system that booked the payment — the ERP's document number, not the provider's own transaction id. This is the reconciliation lookup. Not unique: a payment cannot be updated here, so several rows may legitimately carry one key, and this may answer more than one. |  |
| reference | string | Exact reference — what the payment is called by: the provider transaction id, else the external id, else the order reference, else the method code. Indexed; the same value other apps' payment pickers show. |  |
| source_synced_at | string | Exact instant a payment was last confirmed against its source. The index behind it is what makes a delta run cheap, and a delta run SORTS (`?order=source_synced_at.desc`) rather than naming one instant — `external_refs` and `source_data` carry no parameter at all, because such a column is compared as a whole document. |  |


```http request
POST https://api.revenexx.com/v1/payments
```

** The checkout's write: it opens the ledger row and takes it as far as the named method allows, in one call. A create cannot omit `method_code` and `amount`; every other column is optional or defaulted by the database. Nothing else about the money is the caller's to choose: `kind`, `provider` and `fee_amount` are read off the method that `method_code` names, so a caller can neither pick an acquirer nor discount its own fee. `amount: 0` is legal (free orders); negative is 400. Eligibility is enforced HERE and not only in the checkout UI — the same country and order-value rules POST /payments/methods/eligible applies answer 422 if the method does not apply to this buyer, and a method the buyer's organization may not use — the organization `organization_id` names or the one the order belongs to — answers 403 `method_not_allowed_for_organization` before anything is written or any provider is asked (RAD-512; `details` names the method, the organization and whether it came from the body or the order). A method limited to customer `segments` (RAD-518) answers 403 `method_not_allowed_for_segment` when the payment is for no organization at all, or for one that is a member of none of them (`details` names the method, its segments, the organization and its source). Both checks fail closed: a customers app that cannot be asked is 503 `organization_lookup_failed` and nothing is created, so an outage never lifts a restriction. What comes back depends on the method: a self-managed one (invoice, prepayment) is `authorized` at once with the dunning clock already started, and a PSP one is `captured` or `authorized`, or `requires_action` with `next_action` — the instruction the storefront must carry out, typically a redirect, set at that status and at no other. Send an `idempotency_key` and a repeat of the same call answers 200 with the payment that key already named, unchanged and not re-authorized; the same key with another method, amount or currency is 409 `idempotency_key_reused`. On a buyer's own call — the gateway resolved a contact — only the checkout's routes answer (eligibility, creating and confirming a payment, the buyer's own payments, vocabularies, catalog, logos); every other route answers 403 `buyer_not_permitted`. What is never stored: the `instrument`, `token` or `card` is handed to the driver in-process and no token or PAN is written to the row. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| amount | number | What the provider is asked to authorize, in `currency`. 0 is legal (a free order) and negative is refused by the handler and by the CHECK behind it. `fee_amount` is recorded beside this and is NOT added to it — a checkout that charges its payment surcharge sends a total that already includes it. |  |
| cart_id | string | The cart this payment pays for. Not a foreign key: the payment is a record of what happened and outlives the cart. Indexed, so it is the cheap way to find the payment behind a checkout. |  |
| contact_id | string | The paying customer contact. Not a foreign key — a payment must survive a contact being merged or erased. Indexed. |  |
| country | string | The buyer's ISO 3166-1 alpha-2 country code, for the eligibility check. A method restricted to countries is refused with 422 without it. |  |
| currency | string | ISO 4217 code the amount and the fee are in. The database bounds the length at three characters and nothing else, so lower case is stored as written. Defaults to EUR. |  |
| customer | object | Who pays, for a provider that asks for it (Novalnet does): handed over with the payment and stored nowhere. Every field optional. A complete `billing` lets the provider's payment page skip its own address form. |  |
| external_id | string | The key this payment has in the system that BOOKED it — the ERP's own document number for the receipt. A different thing from `psp_payment_id`, which is the provider's own transaction id: one payment is known to two systems and this is the merchant's side of that pair, which is what makes a reconciliation run possible at all. Free text, nullable, and deliberately NOT unique — a payment cannot be updated here, so there is no upsert for a uniqueness rule to serve, and an import that must not book twice sends its key as `idempotency_key` too and gets the same payment back with 200. null for a payment a checkout made, which is the ordinary case. |  |
| external_refs | object | Every OTHER system that knows this payment, keyed by system name — a second ERP, a bank statement reference, a dunning platform. `external_id` is the leading system and `psp_payment_id` is the provider's own; this is the rest. Free jsonb: the database constrains neither the keys nor the values. Not a query parameter — such a column is compared as a WHOLE document, so a filter over part of one is refused rather than answered. |  |
| idempotency_key | string | The caller's own key for this creation attempt. Sending it again answers the SAME payment with 200 instead of creating a second one — which is what makes a retried checkout safe. Unique per tenant, so a filter on it answers at most one row. The replay answers 200, not 201. |  |
| instrument | object | What the buyer pays with, handed to the provider for this one call and written nowhere. A typed instrument is `{ type: '<connector>_<kind>', …fields }` — a type opening with a catalog code and an underscore; any other `type` (`{ type: 'card', token }`) is an untyped token as before — produced by the provider's own card field in the browser: `{ type: 'novalnet_card', pan_hash, unique_id }` from Novalnet's card iframe. The untyped `{ token }` (or the top-level `token`) is a provider token such as Stripe's `pm_…`. No instrument at a connector with a payment page sends the buyer there (`requires_action`, redirect). A connector refuses what it does not take with 422 `instrument_not_accepted` — Novalnet takes no card data and no plain token, only its card field's reference. |  |
| language | string | The language the provider's payment page speaks to the buyer, as a two-letter code. German when absent. |  |
| metadata | object | Free-form data to keep on the payment. Merged with the keys this app writes itself (`provider_method`, `return_url`, later the cancel/refund reasons), which win on a collision. |  |
| method_code | string | The `code` of the payment method this payment was made with, copied at creation. Deliberately a code and not a foreign key: the ledger records what happened and has to outlive the configuration it happened under. It must name a method this tenant has configured; eligibility for the buyer context below is re-checked here, whatever the checkout showed. |  |
| order_id | string | The order this payment is for, as the orders app knows it (its uuid). Optional. When it is sent, the payment is checked against the order before anything is written: its currency must be the order's (409 `currency_mismatch`), and together with every payment of the order that is created, requires_action, authorized or captured it must not exceed the order's `grand_total` (409 `amount_exceeds_order`) — several payments per order are fine. A `cancelled` order takes no payment (409 `order_not_payable`); every other order status passes. An order that does not exist is 400 `unknown_order`; an orders app that cannot be asked is 502 `orders_unavailable` and nothing is created. On a buyer's own call the order must be the buyer's (400 `buyer_mismatch`). Left out, the payment is accepted unchecked, as before 1.0 — a purchase under approval has no order yet. |  |
| order_ref | string | The external order reference the checkout wrote onto the payment. It is what POST /payments/orders/{order_ref}/capture resolves and the fallback key a PSP webhook is matched on when it carries no transaction id — so an integration that leaves it null gives up both. Free text with no uniqueness: several payments may share one reference. When a payment is created without `order_id`, a reference that names exactly one order of the tenant — its id or its number — in the payment's currency, with a total the payment fits into, links the payment to that order (`order_id`, `organization_id`); one that does not, or an orders app that does not answer within three seconds, leaves the payment unlinked and is never a refusal. |  |
| organization_id | string | The buyer's organization, checked and not stored (RAD-512): the payment is refused with 403 `method_not_allowed_for_organization` when the organization's non-empty `allowed_payment_methods` does not list `method_code`. The organization of the order the payment names is checked the same way whether or not this is sent, and it is the one the payment records. An organization the customers app does not know is 400 `unknown_organization`; a customers app that cannot be asked is 503 `organization_lookup_failed`. A method limited to customer `segments` (RAD-518) needs every organization the payment is for — this one and the order's — to be a member of one of them, and one at all: otherwise 403 `method_not_allowed_for_segment`. Not a uuid: 400 `invalid_value`. |  |
| return_url | string | Where the PSP sends the buyer back after a redirect or a 3-D Secure challenge. Kept in `metadata.return_url` and handed to the driver — a PSP method that needs a redirect and has none leaves the buyer stranded at the provider. |  |
| source_data | object | What the source said about this payment, kept as it said it. `system` names it, `etag` is the token an `If-Match` write-back has to hand back — there is nowhere else to keep it between two runs — and `raw` holds the source fields this app does not model, so they survive a round trip instead of being lost. Free jsonb; nothing here is read by this app. |  |
| source_synced_at | string | When this payment was last confirmed against the system that booked it. What a delta run asks for changes since, and what tells an operator a feed has gone quiet — a capture or a refund does not touch it, because it says when the SOURCE was last seen and not when the row moved. Indexed, and null for a payment no source owns. |  |


```http request
POST https://api.revenexx.com/v1/payments/dunning/scan
```

** Classifies every unpaid self-managed payment (invoice, prepayment) as on time / reminder due / overdue from payment_reminder_after_days and overdue_after_days, writes the stage and the next due date, and reports PSP payments still waiting on a callback longer than webhook_stale_after_minutes. Pure function of each payment's age, so it is idempotent — it also runs daily as the 'dunning-scan' schedule. It classifies and does not send: a stage change emits payment.updated, and what a reminder looks like is the merchant's workflow. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
POST https://api.revenexx.com/v1/payments/errors/redact
```

** Rows written before the failure taxonomy still store the provider's/runtime's raw text in error_message. API responses never repeat it (the read path projects), but the column is also read directly through Baseline, so it needs rewriting once per tenant. Dry-run by default — reports what it would touch and changes nothing until apply:true. Idempotent: rows already carrying a taxonomy message are skipped. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| apply | boolean | Write the reclassified values. Defaults to false, which reports what WOULD change and touches nothing. |  |
| limit | integer | How many payments to scan, oldest first. Defaults to 500, capped at 5000 — a tenant with more pre-taxonomy rows needs several runs, and re-running is free. |  |


```http request
POST https://api.revenexx.com/v1/payments/orders/relink
```

** Resolves the `order_ref` of payments that name no `order_id` to the order it names — by id when it is one, otherwise by number through the orders app — and writes `order_id` and the order's `organization_id`, nothing else. A payment that already names its order but no organization gets the order's organization. A match is linked only when it can have been this payment's order: the same currency, an amount within the order's total, and an order no younger than the payment — a number a later order reuses is reported, never linked. It is the same resolution creating a payment now runs, for payments written before it did. Dry-run by default — reports what it would link and changes nothing until apply:true. Oldest first, `limit` rows a run; `after` continues from the `next` of the previous run. Idempotent: a linked payment is no longer scanned. An orders app that cannot be asked answers 502 `orders_unavailable` and the run stops where it was. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| after | string | Continue after this creation time — the `next` a previous run answered. Left out, the scan starts at the oldest payment. |  |
| apply | boolean | Write the links. Defaults to false, which reports what WOULD be linked and touches nothing. |  |
| limit | integer | How many payments without an organization to scan, oldest first. Defaults to 100, capped at 500. |  |


```http request
POST https://api.revenexx.com/v1/payments/orders/{order_ref}/capture
```

** This is the hook the tenant's `auto_capture_policy: 'on_ship'` was written for: fulfilment knows the order it shipped and not the payment ids behind it, so the shipment calls this one route with the reference it already holds and the money for that order is collected in a single request. Resolves payments by their order_ref (the same key the PSP webhooks fall back to), captures every authorized one and reports the rest instead of failing — an order whose payment was already captured is a successful no-op, and a provider that refuses one payment lands in `skipped` rather than failing the call. Note that payments.order_ref is nullable with no foreign key: this route is exactly as good as the reference the checkout writes onto the payment. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| order_ref | string | **Required** The external order reference the checkout wrote onto the payment, trimmed before it is resolved. Free text — the example is an invented shape, not a reference any tenant holds, and one no payment carries answers 404. |  |


```http request
GET https://api.revenexx.com/v1/payments/vocabularies
```

** The enums this app owns, four of them: statuses, method kinds, fee types and dunning stages. This is the index and carries a name and a title per set and nothing more — the values themselves, with their labels and badge tones, are one call further down at GET /payments/vocabularies/{name}, so a client that only needs to know which sets exist does not pay for all of them. Values come out of the CHECK constraints, so what is served is what the database enforces — a client renders a status this app adds without a release of its own. **


```http request
GET https://api.revenexx.com/v1/payments/vocabularies/{name}
```

** One set in full: every value it permits, the label to show for each and the badge tone to render it in, which is what a client needs to draw a status chip without hard-coding this app's enums. The value set is parsed out of the CHECK constraint in schema.json, so what is served IS what the database enforces. Labels are curated on top and can only add words and colour — a permitted value nobody labelled still appears, titled from its own key, which is why `title` and `description` are a locale map on a labelled value and a plain string on an unlabelled one. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** Which vocabulary to read. The set is closed: GET /payments/vocabularies lists exactly these. |  |


```http request
POST https://api.revenexx.com/v1/payments/webhooks/{provider}
```

** The sink a PSP callback ends up in, and an inbound ingress endpoint in the sense of ADR-0066: the provider never posts here directly, it posts to webhooks.revenexx.com, which verifies and captures the delivery and dispatches its envelope to this route through the gateway. That indirection is also what makes this the one override point for PSP callback handling — everything a callback does to the ledger happens here and nowhere else, so a deployment that needs a provider's callbacks normalized differently replaces this operation instead of touching the lifecycle routes. Consumes the dispatch envelope from webhooks.revenexx.com: normalizes the provider callback (stripe payment intents, PayPal events, the payment SDK's reading of the provider's own shape + a generic shape), resolves the payment by psp_payment_id or order_ref and moves the ledger. An envelope the edge did not verify is verified here, per the provider's `webhook_verification`: the payment SDK checks the provider's signature (prism), the app checks Stripe's signature header or asks PayPal's verify API, or — for a provider whose callback cannot be verified but whose payment can be read back — only the payment id is taken and the status is fetched from the provider (refetch); PayPal or the provider not answering is a 502 the dispatcher retries. Facts only move forward — provider retries and redeliveries are idempotent no-ops; a callback nobody verified is refused. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| provider | string | **Required** The catalog provider code whose callback shape to normalize. Anything the normalizer does not recognise is read as the generic {event, psp_payment_id?, order_ref?, error?} envelope rather than refused. |  |
| id | any | The dispatcher's delivery id. Echoed back as `delivery_id` so a delivery and what the ledger did can be correlated. |  |
| received_at | any | When the ingress received the callback. A Stripe signature must lie within 300 seconds of it — of the receipt, not of the delivery, so a retry or a redelivery later is still genuine. |  |
| request | object | The captured HTTP request as the PSP sent it. |  |
| verified | any | Whether the ingress verified the callback at the edge. `true` is taken on the edge's word. Anything else — the payments endpoint runs the edge profile `none`, so its envelopes always say `false` — is verified by this app per provider (`webhook_verification`): a callback it cannot verify is refused with 422 `webhook_unverified`. |  |


```http request
GET https://api.revenexx.com/v1/payments/{id}
```

** One ledger row in full: the amount and the fee that were computed at creation, the method code and PSP it was made through, where it stands in the lifecycle, the timestamp of each transition it has been through (`authorized_at`, `captured_at`, `failed_at`, `refunded_at`), the dunning columns the daily scan maintains and, while the buyer still has something to do, `next_action`. This is the call to poll after sending a buyer to a PSP redirect. Two things it does not do: `error_message` is answered from the failure taxonomy and never carries the provider's or the runtime's own words, and there is no route that resolves a payment by `order_ref` — that column is nullable and not unique, so it is a filter on the list (`GET /payments?order_ref=…`) which may legitimately answer several rows. On a buyer's own call a payment of another contact answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The payment. A uuid — the data plane casts this segment and answers 400, not 404, for anything else. |  |


```http request
POST https://api.revenexx.com/v1/payments/{id}/cancel
```

** Drops the claim before any money has been taken — the abandoned basket, the buyer who never came back from the redirect, the invoice an operator writes off. It is the only transition that starts from three statuses rather than one, because everything short of captured can still be released. A captured payment is not cancellable at all: that is a refund, and the lattice answers 400 rather than pretending. Unlike capture and refund this transition has no time window — the merchant's `capture_expiry_days` and `refund_window_days` do not apply, so a stale authorization can always be released even once it is too old to collect. On a PSP payment the provider is called and the `reason` in the body is passed to it, so it reaches the PSP's own cancellation-reason field as well as being stored under `metadata.cancel_reason`. Cancelling stops the dunning clock: the stage goes back to `none` and the due date is cleared. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The payment. A uuid — the data plane casts this segment and answers 400, not 404, for anything else. |  |
| reason | string | The operator's own words for why. Kept on the payment (`metadata.cancel_reason` / `metadata.refund_reason`) AND handed to the provider's own cancellation or refund reason field, so it is readable in the PSP's dashboard too. Trimmed and cut at 500 characters. |  |


```http request
POST https://api.revenexx.com/v1/payments/{id}/capture
```

** Collects money that is currently only reserved. It starts from `authorized` and from nothing else — under `auto_capture_policy: 'immediate'` a payment is captured in the same request that created it and never passes through here, so this is the route for the 'manual' and 'on_ship' policies, and POST /payments/orders/{order_ref}/capture is the same operation addressed by the order reference a warehouse actually holds. There is no request body and no amount: the ledger carries one amount and one status, so a capture is the whole authorization or nothing. On a self-managed payment it takes no PSP anywhere near it — it records that an invoice or a prepayment was paid, and stops the dunning clock. Refused with 422 once the authorization is older than the tenant's `capture_expiry_days` (the message carries both numbers), because an expired authorization is declined by the provider anyway and a 422 here is the cheap version of finding out later. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The payment. A uuid — the data plane casts this segment and answers 400, not 404, for anything else. |  |


```http request
POST https://api.revenexx.com/v1/payments/{id}/confirm
```

** The other half of a redirect. POST /payments answered `requires_action` with a `next_action` the storefront carried out — a 3-D Secure step, a wallet approval, a bank login — and this is the call that asks the PSP how it went and writes the answer to the ledger. It starts from `requires_action` and from nothing else, so a payment that already came back authorized needs no confirm and the lattice answers 400 rather than repeating one — except a payment a checkout flow made, which answers as it stands (200). `next_action` is cleared by this call whatever the outcome. Where the tenant's `auto_capture_policy` is 'immediate' the money is taken straight after the authorization, in the same request, so a successful confirm can come back `captured` rather than `authorized`; a failed auto-capture does not fail the confirm, because a good authorization is worth more than a tidy status. On a buyer's own call a payment of another contact answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The payment. A uuid — the data plane casts this segment and answers 400, not 404, for anything else. |  |
| return_params | object | Every query parameter the provider appended when it sent the buyer back, as received. The app checks what proves the return genuine (Novalnet: `checksum` over `tid`, `status` and the secret the app kept) and then reads the status from the provider itself — the parameters' own status is never believed. A failed return without a checksum moves nothing: the payment stays `requires_action` until the provider's callback or the page's expiry closes it. |  |


```http request
POST https://api.revenexx.com/v1/payments/{id}/refund
```

** Gives captured money back. It starts from `captured` and from nothing else — money that was only authorized is cancelled, not refunded, and the lattice answers 400 rather than guessing which was meant. All or nothing: the ledger carries one amount and one status, so there is no partial refund and no second one to express — a refunded payment is refunded in full, and a repeat is a 400 because `refunded` is not a status a refund starts from. The `reason` in the body is handed to the driver in the same call, so it reaches the PSP's own refund-reason field rather than being a note only this database ever sees, and it is stored under `metadata.refund_reason`. On a self-managed payment nothing is sent anywhere: it records that the merchant paid the buyer back by their own means. Refused with 422 once the capture is older than the tenant's `refund_window_days` (the message carries both numbers) — past that the provider stops accepting a refund against the transaction and it has to be made by bank transfer. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The payment. A uuid — the data plane casts this segment and answers 400, not 404, for anything else. |  |
| reason | string | The operator's own words for why. Kept on the payment (`metadata.cancel_reason` / `metadata.refund_reason`) AND handed to the provider's own cancellation or refund reason field, so it is readable in the PSP's dashboard too. Trimmed and cut at 500 characters. |  |

