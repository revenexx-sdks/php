# PaymentsProviders Service


```http request
GET https://api.revenexx.com/v1/payments/logos/{slug}
```

** Answers the SVG document for a catalog provider code (a shipped assets/logos/{code}.svg, otherwise a generated monogram tile), with content-type image/svg+xml and a one-day cache. For a connector whose brand files are on the platform CDN it redirects (302) there instead: to the full logo, or with `?variant=symbol` to the square symbol. It is the one route in this app that needs no tenant identity: the logos are bundled with the app rather than owned by anyone, so nothing here is tenant data and no key or tenant header is required to fetch one — which is what lets a storefront or a Cockpit screen point an <img> straight at it: https://api.revenexx.com/v1/payments/logos/stripe. Declared unauthenticated, so the gateway serves it with no header at all and passes the content-type, the cache headers and the redirect through. The app domain itself does not answer the internet. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | **Required** A catalog provider code, as GET /payments/providers/catalog lists it. Case-insensitive, and a trailing '.svg' is ignored. Not tenant data: the logos ship with the app and are identical for everyone. |  |
| variant | string | Which image of a connector with brand files on the CDN to redirect to: the full `logo` (default) or the square `symbol`. Without uploaded files both answer the same monogram tile. | logo |


```http request
GET https://api.revenexx.com/v1/payments/providers
```

** PSP secrets are write-only: 'credentials' and 'webhook_secret' are accepted on create/update, stored for the drivers, and never returned by any route — the responses carry the public columns only (id, provider, name, enabled, test_mode, options, timestamps). To rotate a secret, write the new value; there is no way to read the current one back. Only the public columns, `limit`, `offset` and `order` are query parameters; anything else — a secret column included — answers 400 `unknown_filter`, whatever its value. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. Anything else is refused with 400. |  |
| provider | string | Exact provider code. |  |
| enabled | boolean | Restrict to enabled or disabled providers. |  |
| test_mode | boolean | Restrict to sandbox or live configurations. |  |


```http request
POST https://api.revenexx.com/v1/payments/providers
```

** Activates one PSP account of this tenant. The `provider` code is not free text: it has to be one the catalog carries, and anything else is refused with 400 and a message listing the codes that are — so GET /payments/providers/catalog is the call that comes first, both for the code itself and for the credential field names this provider expects. PSP secrets are write-only: 'credentials' and 'webhook_secret' are accepted on create/update, stored for the drivers, and never returned by any route — the responses carry the public columns only (id, provider, name, enabled, test_mode, options, timestamps). To rotate a secret, write the new value; there is no way to read the current one back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| checkout_mode | string | How the storefront takes a payment with this provider (RAD-364): 'hosted' sends the buyer to the provider's own payment page, 'embedded' draws the provider's card field in the shop and charges what it hands over. Only a connector whose catalog entry declares `checkout` takes it, and only one of the modes it lists there (`checkout_modes`); null means the connector's default, which is what the answers carry. The app takes both flows whatever the mode says, so a storefront whose card field cannot load can still fall back to the payment page. Labelled by the `checkout-modes` vocabulary. A mode the connector does not list is 400 `invalid_value`; a connector with no checkout is 400 `checkout_not_supported`. |  |
| credentials | object | The PSP's own API credentials, under the key names of the payment SDK's config for that connector — `GET /payments/providers/catalog` publishes them per provider as `credential_schema` (labelled, with which are required and which are secret) and `credential_fields` (names only). Stripe: `api_key`; PayPal: `client_id` + `client_secret`; Novalnet: `product_activation_key` + `payment_access_key` + `tariff_id`. A key the connector does not take is refused with 400 `unknown_credential_key`; a key an earlier version spelled differently (Novalnet `api_key`) is stored under today's name. They come from the provider's own dashboard, are handed to the driver in-process, and are never read back by any route. Write-only: to rotate one, write the new value. Whatever a document shows here is a placeholder. |  |
| enabled | boolean | Only an enabled provider takes NEW payments: a method pointing at a disabled one falls through to the tenant's `fallback_provider`, and to a 422 if there is none. Nothing else reads it — capture, cancel and refund on the payments this PSP already holds go on working — which is what makes disabling the safe retirement and deleting the refused one. Defaults to false — finish the credentials before switching it on. |  |
| name | string | Operator-facing name of the configuration. Defaults to the catalog label, and is worth changing when a tenant runs two accounts with one PSP. null, omitted or empty falls back to the catalog label. |  |
| options | object | Per-provider switches this app understands, plus anything the merchant keeps beside them. Four keys are the app's own: `logo_url` (the bundled logo, filled in when the provider is seeded — superseded by the generated `logo_url` column), `capture_method` and `three_ds` (what the prism driver does today), and `last_check` (the last connection check). Free jsonb — an unknown key is stored and ignored. |  |
| provider | string | The catalog code of the PSP this row configures — one row per provider per tenant. GET /payments/providers/catalog lists every code that may appear here. It is what every payment and every method naming this PSP resolves it by, so changing it is refused with 409 for as long as one of them does. Required on create, and refused with 400 when the catalog does not carry it. |  |
| public_key | string | The one non-secret key the provider's card field needs in the buyer's browser (RAD-364) — Novalnet's client key, Stripe's publishable key. Public by definition: it is answered to the storefront with every eligible method. Only a connector whose catalog entry declares `checkout.public_key` takes it, in the shape declared there; a value equal to one of the row's credentials is refused. A Stripe row that kept it as `options.publishable_key` before this column existed is answered from there. A value of the wrong shape is 400 `invalid_value`, one of the row's secrets 400 `public_key_is_secret`. |  |
| test_mode | boolean | Whether the driver talks to the PSP's sandbox. New configurations start in test mode: a provider nobody verified must not touch live money. Unstated takes the tenant's own `test_mode_default` setting. |  |
| webhook_secret | string | The signing secret the PSP issues when its webhook endpoint is created, in the provider's own dashboard. webhooks.revenexx.com verifies each callback against it before the dispatcher hands the envelope to this app. Write-only, like `credentials`: it is stored, used, and never read back by any route, so there is nothing to compare a value against — to rotate it, write the new one. Whatever a document shows here is a generated placeholder, not a usable secret — writing it verbatim leaves every callback failing verification. |  |


```http request
GET https://api.revenexx.com/v1/payments/providers/catalog
```

** The connectors this app offers, presented for a picker: EU-headquartered providers first by rank (Novalnet and Mollie lead), then the rest of Europe, then everything else — every entry says its `region`, `hq_country` and whom it is `recommended_for`. Read it to build the "add provider" picker and the credentials form: `credential_schema` is the labelled list of keys to put inside `credentials` (with help text, whether each is required and whether it is a secret), and `credential_fields` the same names as a flat list. Codes POST /payments/providers accepts are these plus the built-in `mock`; nothing is listed that the bundled driver cannot run, and a code the app knows but does not offer is refused on create (422 `provider_not_offered`). It says nothing secret about this tenant — only which codes it already has (`configured`, `addable`). `testable` says whether POST /payments/providers/{id}/check can check it. Answers an `ETag`; send it back as `If-None-Match` for a 304. **


```http request
DELETE https://api.revenexx.com/v1/payments/providers/{id}
```

** Removes the PSP account row and its stored secrets, once nothing depends on it any more. The three tables of this app carry no foreign keys at all: a payment names its method by `method_code` and its acquirer by `provider`, both plain text, because a payment records what happened and has to survive the configuration it was made with. So the database will not stop this — whatever the ledger still names, it goes on naming. So the database will not stop this and the count is taken HERE, exactly as DELETE /payments/methods/{id} takes it, and answered as one 409 carrying both numbers. Counted first: every payment still in a status a transition starts from — created, requires_action, authorized or captured — because capture, cancel and refund all resolve the provider BY CODE and would answer 422 `provider_not_configured` with the row gone, leaving an authorization that can neither be collected nor released and a captured payment that can no longer be refunded here at all. Counted second: every payment method naming this provider, because POST /payments/methods/eligible does not check providers, so a checkout would go on offering a method whose next POST /payments fails at authorization unless the tenant's `fallback_provider` names one that is still configured. What is deliberately NOT counted is a settled payment — failed, cancelled or refunded: no transition starts there, so nothing will ask this provider about it again, and a `provider` code is closed catalog data that goes on meaning Stripe or PayPal with no configuration behind it. The refusal names `enabled: false` because that is usually what was meant: a disabled provider stops taking NEW payments exactly as a deleted one does, and every transition on the payments it already holds keeps working, since only the create path asks whether it is enabled. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The PSP configuration. A uuid — the data plane casts this segment and answers 400, not 404, for anything else. |  |


```http request
GET https://api.revenexx.com/v1/payments/providers/{id}
```

** PSP secrets are write-only: 'credentials' and 'webhook_secret' are accepted on create/update, stored for the drivers, and never returned by any route — the responses carry the public columns only (id, provider, name, enabled, test_mode, options, timestamps). To rotate a secret, write the new value; there is no way to read the current one back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The PSP configuration. A uuid — the data plane casts this segment and answers 400, not 404, for anything else. |  |


```http request
PUT https://api.revenexx.com/v1/payments/providers/{id}
```

** A partial write: omitted fields keep their value. Three things are changed here in practice — the `credentials` (and `webhook_secret`) when a key is rotated, `test_mode` when an account moves from the PSP's sandbox to live, and `enabled` when it is switched on or taken out of service. PSP secrets are write-only: 'credentials' and 'webhook_secret' are accepted on create/update, stored for the drivers, and never returned by any route — the responses carry the public columns only (id, provider, name, enabled, test_mode, options, timestamps). To rotate a secret, write the new value; there is no way to read the current one back. One field is not like the others: `provider` is the CODE every payment and every method resolves this PSP by, so writing a different one is the delete through another door and is refused with the same 409 while anything still names the current code. Switching acquirer is a second configuration plus `enabled: false` on this one, never a rename. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The PSP configuration. A uuid — the data plane casts this segment and answers 400, not 404, for anything else. |  |
| checkout_mode | string | How the storefront takes a payment with this provider (RAD-364): 'hosted' sends the buyer to the provider's own payment page, 'embedded' draws the provider's card field in the shop and charges what it hands over. Only a connector whose catalog entry declares `checkout` takes it, and only one of the modes it lists there (`checkout_modes`); null means the connector's default, which is what the answers carry. The app takes both flows whatever the mode says, so a storefront whose card field cannot load can still fall back to the payment page. Labelled by the `checkout-modes` vocabulary. A mode the connector does not list is 400 `invalid_value`; a connector with no checkout is 400 `checkout_not_supported`. |  |
| credentials | object | The PSP's own API credentials, under the key names of the payment SDK's config for that connector — `GET /payments/providers/catalog` publishes them per provider as `credential_schema` (labelled, with which are required and which are secret) and `credential_fields` (names only). Stripe: `api_key`; PayPal: `client_id` + `client_secret`; Novalnet: `product_activation_key` + `payment_access_key` + `tariff_id`. A key the connector does not take is refused with 400 `unknown_credential_key`; a key an earlier version spelled differently (Novalnet `api_key`) is stored under today's name. They come from the provider's own dashboard, are handed to the driver in-process, and are never read back by any route. Write-only: to rotate one, write the new value. Whatever a document shows here is a placeholder. |  |
| enabled | boolean | Only an enabled provider takes NEW payments: a method pointing at a disabled one falls through to the tenant's `fallback_provider`, and to a 422 if there is none. Nothing else reads it — capture, cancel and refund on the payments this PSP already holds go on working — which is what makes disabling the safe retirement and deleting the refused one. Defaults to false — finish the credentials before switching it on. |  |
| name | string | Operator-facing name of the configuration. Defaults to the catalog label, and is worth changing when a tenant runs two accounts with one PSP. Written straight to the database, which refuses an empty one. |  |
| options | object | Per-provider switches this app understands, plus anything the merchant keeps beside them. Four keys are the app's own: `logo_url` (the bundled logo, filled in when the provider is seeded — superseded by the generated `logo_url` column), `capture_method` and `three_ds` (what the prism driver does today), and `last_check` (the last connection check). Free jsonb — an unknown key is stored and ignored. |  |
| provider | string | The catalog code of the PSP this row configures — one row per provider per tenant. GET /payments/providers/catalog lists every code that may appear here. It is what every payment and every method naming this PSP resolves it by, so changing it is refused with 409 for as long as one of them does. Required on create, and refused with 400 when the catalog does not carry it. |  |
| public_key | string | The one non-secret key the provider's card field needs in the buyer's browser (RAD-364) — Novalnet's client key, Stripe's publishable key. Public by definition: it is answered to the storefront with every eligible method. Only a connector whose catalog entry declares `checkout.public_key` takes it, in the shape declared there; a value equal to one of the row's credentials is refused. A Stripe row that kept it as `options.publishable_key` before this column existed is answered from there. A value of the wrong shape is 400 `invalid_value`, one of the row's secrets 400 `public_key_is_secret`. |  |
| test_mode | boolean | Whether the driver talks to the PSP's sandbox. New configurations start in test mode: a provider nobody verified must not touch live money. Unstated takes the tenant's own `test_mode_default` setting. |  |
| webhook_secret | string | The signing secret the PSP issues when its webhook endpoint is created, in the provider's own dashboard. webhooks.revenexx.com verifies each callback against it before the dispatcher hands the envelope to this app. Write-only, like `credentials`: it is stored, used, and never read back by any route, so there is nothing to compare a value against — to rotate it, write the new one. Whatever a document shows here is a generated placeholder, not a usable secret — writing it verbatim leaves every callback failing verification. |  |


```http request
POST https://api.revenexx.com/v1/payments/providers/{id}/check
```

** "Verbindung prüfen": one cheap authenticated call to the provider in the configuration's own environment (sandbox in test mode, live otherwise) — Stripe reads its balance, PayPal issues an access token, Novalnet reads the merchant details. Nothing is charged and nothing is created at the provider. The outcome is stored as `options.last_check` `{ at, ok, code, environment }` and answered with the configuration; `code` is ok, auth_failed, environment_mismatch (a live key on a test-mode provider or the reverse), missing_credentials, unreachable or provider_error. Credentials appear in no answer and no log. Only connectors the catalog marks `testable` can be checked. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The PSP configuration. A uuid — the data plane casts this segment and answers 400, not 404, for anything else. |  |

