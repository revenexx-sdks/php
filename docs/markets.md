# Markets Service


```http request
GET https://api.revenexx.com/v1/markets
```

** Every column is an exact-match filter and they combine with AND (?code=northwind); each one is declared as a query parameter above. A `?column=value` this entity does not have is DROPPED rather than refused — the call answers 200 with the unfiltered list — and `filter` echoes what was actually applied, which is the only way to tell that apart from a filter that matched nothing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | Exact match on `id`. Primary key. Note that OTHER apps do not store this: the market scope dimension is keyed on `code` (manifest `provides_scopes.slug_source = markets.code`), so a row elsewhere that is "in this market" carries the code, not this uuid. It is the item routes and /context that want this value. |  |
| code | string | Exact match on `code`. Market code, unique per tenant, and the single most load-bearing string in this app: it IS the market scope slug. The Entity Scoping Engine publishes it as the `market` dimension (`scope_context.market` in the JWT), and every other commerce app — products, prices, orders, customers — stores THIS value to say which market a row belongs to. Renaming it would re-key that scope for everyone, so it is fixed once the market exists (an update that changes it is a 409). Accepted in place of the uuid on /readiness, /clone, /backfill and /make-default — but not on the item routes or /context, which take a uuid only. |  |
| name | string | Exact match on `name`. Display name, in the operator's own language. Cockpit copy only — nothing resolves a market by it. |  |
| labels | string | Exact match on `labels`. Exact whole-document equality on the jsonb: the value is a whole JSON document and has to match every key, so this is not a path or a containment query. Key order and whitespace are irrelevant — the comparison is semantic. A value that does not parse as JSON is refused with 400 `invalid_value` rather than answered with zero rows. Localized display names for storefronts, keyed by locale: a flat {locale: label} map, one level deep, string values. WHICH key to write is not free — GET /markets/{id}/context returns `locale_policy`, whose `write` is the key this tenant keys by (a full locale under regional granularity, a bare language under language granularity) and whose `read` is the order to try. Null means nothing is translated and `name` is all there is. |  |
| currency | string | Exact match on `currency`. Base currency this market quotes in — ISO 4217, and schema.json's own default is 'EUR'. This is the single currency prices are STATED in; the currencies collection under the market is the wider set it accepts. A base currency missing from that collection is a blocking readiness failure. |  |
| ship_from_country | string | Exact match on `ship_from_country`. The country this market ships from — upper-case ISO 3166-1 alpha-2 (RAD-246). Documents print an address for this country when they carry no sender address of their own, so it is what decides whether an address counts as abroad. The platform passes it to every app next to the market code. Required on every market written since 3.1.0: a create without it takes it from a code that is a country code (`de` → DE) and is refused otherwise; a market stored before then may answer null until the backfill has run. |  |
| ship_from_country_review | boolean | Exact match on `ship_from_country_review`. True when the backfill could not take `ship_from_country` from the code and filled in the tenant's first market country as a guess. Readiness reports it as a warning until a write names the country, which clears it. Never written by a caller. |  |
| seller | string | Exact match on `seller`. The legal entity this market sells as, by its key in Ledger (GET /v1/company/entities lists them). Null means the market follows the tenant's default legal entity. A domain that names a seller of its own wins over its market's. The key is stored as written and not checked against Ledger: a key Ledger does not know falls back to the default when it is resolved. |  |
| status | string | Exact match on `status`. Default 'active'. Only an active market serves a storefront; 'inactive' keeps the market and all its configuration but takes it out of service. Readiness reports an active market that cannot trade as `serving: true, ready: false` — live and broken. |  |
| is_default | boolean | Exact match on `is_default`. The tenant default market — what a call naming no market falls back to. Exactly one market holds it, and it is moved only with POST /markets/{id}/make-default: a create may set it only while the tenant has none, and an update cannot change it. |  |
| position | integer | Exact match on `position`. Sort position among the tenant's markets, ascending, default 0. Presentation only — it decides the order the Cockpit and a market picker list them in, and nothing resolves a market by it. |  |
| created_at | string | Exact match on `created_at`. When the market row was inserted. Set by the database; never writable. |  |
| updated_at | string | Exact match on `updated_at`. When the market row was last written. Set by the database on every update; never writable. |  |
| limit | integer | Page size (default 50, max 200). Out of range is CLAMPED, not refused — ?limit=999 answers 200 with 200 rows, and `page.limit` says so. |  |
| offset | integer | Row offset for pagination (default 0). A negative offset is clamped to 0 rather than refused. |  |
| order | string | Sort as 'column' | 'column.asc' | 'column.desc'. The direction is lower case, and the column has to exist: id, code, name, labels, currency, ship_from_country, ship_from_country_review, seller, status, is_default, position, created_at, updated_at. |  |


```http request
POST https://api.revenexx.com/v1/markets
```

** A market needs a 'code' and a 'name' — currency defaults to EUR. A tenant's first market starts active unless the body names a status, and becomes the default market unless the body sends `is_default: false` or creates it inactive; `is_default: true` on an inactive market is refused with 409 `default_market_inactive`. Every later market starts inactive unless the body names a status, because it still needs its locales, currencies and tax classes before it sells. To get a market that can actually trade, clone an existing one instead: POST /markets/{id}/clone. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| code | string | Market code — the market scope slug every other app stores. Lowercase letters, digits and underscores, starting with a letter, at most 63 characters (400 `invalid_market_code`). Fixed once the market exists: an update that changes it is refused with 409 `code_immutable`; the same value sent back is accepted and ignored. |  |
| currency | string | Base currency, upper-case ISO 4217 (400 `invalid_currency` otherwise — it is not uppercased for you). Defaults to EUR. |  |
| is_default | boolean | The tenant default flag. On a create, `true` is accepted only while the tenant has no default market (409 `default_exists` otherwise). On an update it cannot change — move it with POST /markets/{id}/make-default (400 `default_via_make_default`); the current value sent back is accepted and ignored. |  |
| labels | object | Localized display names for storefronts, keyed by locale: a flat {locale: label} map, one level deep, string values. WHICH key to write is not free — GET /markets/{id}/context returns `locale_policy`, whose `write` is the key this tenant keys by (a full locale under regional granularity, a bare language under language granularity) and whose `read` is the order to try. Null means nothing is translated and `name` is all there is. |  |
| name | string | Display name, in the operator's own language. Cockpit copy only — nothing resolves a market by it. |  |
| position | integer | Sort position among the tenant's markets, ascending, default 0. Presentation only — it decides the order the Cockpit and a market picker list them in, and nothing resolves a market by it. |  |
| seller | string | Key of the legal entity this market sells as: lowercase letters, digits and hyphens, starting with a letter, 2 to 32 characters (400 `invalid_seller` otherwise). Omitted on a create or sent as null, the market follows the tenant's default legal entity. Whether Ledger knows the key is not checked. |  |
| ship_from_country | string | Upper-case ISO 3166-1 alpha-2 country this market ships from, checked against the assigned codes (400 `invalid_country` otherwise — it is not uppercased for you). On a create it may be omitted only when the code is a country code, and is then taken from it (`de` → DE); otherwise 400 `ship_from_country_required`. On an update it cannot be cleared. Naming it confirms it and clears `ship_from_country_review`. |  |
| ship_from_country_review | boolean | Set by the backfill only. A body may send back `false` or the stored value; anything else is refused with 400 `server_owned_field`. |  |
| status | string | Default 'active'. Only an active market serves a storefront; 'inactive' keeps the market and all its configuration but takes it out of service. Readiness reports an active market that cannot trade as `serving: true, ready: false` — live and broken. |  |


```http request
POST https://api.revenexx.com/v1/markets/defaults
```

** Stores, for this tenant, every setting the app needs STORED rather than merely declared and that the tenant has not stored yet — today `locale_granularity`, which the search service refuses to publish without. The value is the declared default, and a value the tenant already stored is never touched, so the call is idempotent and safe to repeat. The app does the same by itself whenever a market's locales change. Answers what was written, what was already stored, and why nothing was written when nothing was. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/markets/locale-policy
```

** How this tenant keys its translations, resolved for a surface that stands in no market at all. The Cockpit edits a tenant BASELINE when no market is selected, and a baseline value has to be readable by every market — so the locale set answered here is the UNION of every market's locales, each one already resolved to the key it is written under, not one market's list and not a pair of setting names to re-implement. Each entry names the markets that asked for that locale: an editor listing six inputs without saying who needs them invites translations nobody will ever read. Write/read keys follow the same two settings as the per-market answer, so a baseline and a market value can never be keyed differently. **


```http request
GET https://api.revenexx.com/v1/markets/setup
```

** What this app needs once before it is ready, as the checklist the Cockpit's „Einrichtung“ shows: every step of `cockpit.json#setup`, done or not, in the order declared. A step is done when what it names exists — at least one market, one locale, one tax class — or, for the locale policy, when the tenant's settings STORE how locales are maintained (the declared default alone is no answer). A read only: it stores nothing. Not cached: a changed setting reaches no code here. **


```http request
GET https://api.revenexx.com/v1/markets/vocabularies
```

** Every closed value set this app owns, listed by name with its title and its description but WITHOUT its values — enough to build a menu of them, and a name to fetch one by when a select box actually needs the values. Static per app version; nothing about a tenant changes it. It reads no table and takes no parameter, so 200 is the only answer it has beyond the gateway's own. **


```http request
GET https://api.revenexx.com/v1/markets/vocabularies/{name}
```

** One value set in full: every value the column may hold, in the order it may hold them, with the copy and the badge tone a client renders each one as. The values are not kept in a list beside the database, they are parsed out of the CHECK constraint in this app's own schema.json — so the set served here IS the set enforced on a write, and a select box built from it cannot offer a value the write would then refuse. A name outside the declared enum is a 404 rather than an empty list — an empty vocabulary and an unknown one mean different things to a select box. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** Which vocabulary to read. The enum is exhaustive — these are every value set this app owns, and anything else is a 404. |  |


```http request
DELETE https://api.revenexx.com/v1/markets/{id}
```

** Deleting a market takes its locales, currencies and tax classes with it: all three carry an ON DELETE CASCADE onto markets.id, so this is never refused for having children. The tenant's default market is not deleted (409 `default_market`) — move the flag first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The market, by its primary key. A uuid — this route does not resolve a market code, so a segment that will not cast is a 400 before any row is read. |  |


```http request
GET https://api.revenexx.com/v1/markets/{id}
```

** Resolved by uuid only — unlike /readiness, /clone, /backfill and /make-default, a market CODE here is a 400 rather than a lookup. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The market, by its primary key. A uuid — this route does not resolve a market code, so a segment that will not cast is a 400 before any row is read. |  |


```http request
PUT https://api.revenexx.com/v1/markets/{id}
```

** Partial: omitted fields keep their value. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The market, by its primary key. A uuid — this route does not resolve a market code, so a segment that will not cast is a 400 before any row is read. |  |
| code | string | Market code — the market scope slug every other app stores. Lowercase letters, digits and underscores, starting with a letter, at most 63 characters (400 `invalid_market_code`). Fixed once the market exists: an update that changes it is refused with 409 `code_immutable`; the same value sent back is accepted and ignored. |  |
| currency | string | Base currency, upper-case ISO 4217 (400 `invalid_currency` otherwise — it is not uppercased for you). Defaults to EUR. |  |
| is_default | boolean | The tenant default flag. On a create, `true` is accepted only while the tenant has no default market (409 `default_exists` otherwise). On an update it cannot change — move it with POST /markets/{id}/make-default (400 `default_via_make_default`); the current value sent back is accepted and ignored. |  |
| labels | object | Localized display names for storefronts, keyed by locale: a flat {locale: label} map, one level deep, string values. WHICH key to write is not free — GET /markets/{id}/context returns `locale_policy`, whose `write` is the key this tenant keys by (a full locale under regional granularity, a bare language under language granularity) and whose `read` is the order to try. Null means nothing is translated and `name` is all there is. |  |
| name | string | Display name, in the operator's own language. Cockpit copy only — nothing resolves a market by it. |  |
| position | integer | Sort position among the tenant's markets, ascending, default 0. Presentation only — it decides the order the Cockpit and a market picker list them in, and nothing resolves a market by it. |  |
| seller | string | Key of the legal entity this market sells as: lowercase letters, digits and hyphens, starting with a letter, 2 to 32 characters (400 `invalid_seller` otherwise). Omitted on a create or sent as null, the market follows the tenant's default legal entity. Whether Ledger knows the key is not checked. |  |
| ship_from_country | string | Upper-case ISO 3166-1 alpha-2 country this market ships from, checked against the assigned codes (400 `invalid_country` otherwise — it is not uppercased for you). On a create it may be omitted only when the code is a country code, and is then taken from it (`de` → DE); otherwise 400 `ship_from_country_required`. On an update it cannot be cleared. Naming it confirms it and clears `ship_from_country_review`. |  |
| ship_from_country_review | boolean | Set by the backfill only. A body may send back `false` or the stored value; anything else is refused with 400 `server_owned_field`. |  |
| status | string | Default 'active'. Only an active market serves a storefront; 'inactive' keeps the market and all its configuration but takes it out of service. Readiness reports an active market that cannot trade as `serving: true, ready: false` — live and broken. |  |


```http request
POST https://api.revenexx.com/v1/markets/{id}/activate
```

** Switches an inactive market to `active`, but only while its readiness verdict is green — the same verdict `GET /markets/{id}/readiness` answers, so a guided setup's last step cannot disagree with the readiness tile. A market that is not ready is refused with 409 `market_not_ready`, and `details.blocking` names what blocks it. An active market is answered unchanged and nothing is written. Accepts an id or a market CODE. `PUT /markets/{id}` with `status: active` is unchanged: this is the guarded way to switch a market on, not the only one. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The market to switch on — a uuid or a market code. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/markets/{id}/backfill
```

** Repairs the market in the path out of a source market that is already right. The two are compared by CODE, collection by collection, and only the codes this market does not already carry are added — so a locale, a currency or a tax class it already holds is left exactly as the merchant left it, rate included, and is never overwritten. Both the path id and `source` are resolved by uuid OR by market code. Idempotent: running it twice adds nothing the second time. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The market being REPAIRED — a uuid or a market code. |  |
| currencies | boolean | Take the source's traded currencies for codes this market does not already carry. Default true. |  |
| locales | boolean | Take the source's locales for codes this market does not already carry. Default true. |  |
| source | string | The market to copy the missing pieces FROM — a uuid or a market code. Must not be the market in the path. Pick a market that is already right; nothing about it is changed. |  |
| tax_classes | boolean | Take the source's tax classes for codes this market does not already carry. An existing code keeps ITS rate — a backfill never re-rates a class the merchant already set. Default true. |  |


```http request
POST https://api.revenexx.com/v1/markets/{id}/clone
```

** Creates a NEW market out of an existing one, taking its locales, its traded currencies, its tax classes and its seller with it in a single call. That is the difference between this and POST /markets: a plain create leaves a row that cannot serve anybody, while what comes back here is a market with a language to render in, a currency to price in and a rate to tax with. The path id is the SOURCE market, resolved by uuid OR by market code. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The SOURCE market to copy — a uuid or a market code. |  |
| code | string | Code of the NEW market (unique per tenant). Lowercase letters, digits and underscores, starting with a letter, at most 63 characters (400 `invalid_market_code`). |  |
| copy_currencies | boolean | Copy the source's traded currencies. Default true. The new market's own base currency is registered and marked default either way. |  |
| copy_locales | boolean | Copy the source's locales. Default true. False leaves the new market with no language of its own, so the tenant fallback_locale is seeded instead — it is never left with none. |  |
| copy_tax_classes | boolean | Copy the source's tax classes, rates and all. Default true. False leaves the market unable to tax anything, which readiness reports as blocking. |  |
| currency | string | Base currency of the new market, upper-case ISO 4217 (400 `invalid_currency` — it is not uppercased for you). Defaults to the source market's, and is registered and marked default on the new one either way. |  |
| name | string | Display name of the new market. Defaults to its code. |  |
| ship_from_country | string | Country the new market ships from, upper-case ISO 3166-1 alpha-2 (400 `invalid_country`). Defaults to the country the new code names when it is a country code, else to the source market's; a clone that ends up with none is refused with 400 `ship_from_country_required`. |  |
| status | string | Status of the new market. Defaults to 'inactive', so it is checked and built out before it serves anyone; send 'active' to put it live with the call. |  |


```http request
POST https://api.revenexx.com/v1/markets/{id}/confirm-ship-from
```

** Clears `ship_from_country_review`, the flag the RAD-246 backfill set on a market whose ship-from country it had to guess. Editing the market clears it only when the country actually changes, because an edit form posts the stored value back and that confirms nothing; this is the call for "the guessed country is right as it is". Accepts an id or a market CODE. Answers the market; a market that carries no flag is answered unchanged and nothing is written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The market whose ship-from country is confirmed — a uuid or a market code. |  |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/markets/{id}/context
```

** The storefront bootstrap: everything a frontend needs to render one market, resolved server-side so no client re-derives it — the market row, its locales, the currencies it trades in and its tax classes; WHICH locale to actually render in and where that answer came from; which key to read and write a translation under; whether the prices it will be handed are gross or net; and whether any of it is trustworthy. One call rather than five, and — more to the point — one place the resolution rules live, instead of a slightly different copy of them in every storefront. This one resolves the market by id only: unlike /readiness, /clone and /backfill, a market CODE here is a 400, not a lookup. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The market. A uuid — this route does not accept a market code. |  |


```http request
POST https://api.revenexx.com/v1/markets/{id}/make-default
```

** A tenant has ONE default market: it is what every call naming none falls back to. Moving the flag from a client was promote-then-demote, two PATCHes that leave two defaults when the second does not land and none when the first does. This is the one call instead — it promotes the market in the path and demotes whoever held the flag in the same operation, writing once per row that was actually wrong and not touching the rest. Accepts an id or a market CODE. Answers the market plus the codes it demoted; repeating the call writes nothing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The market to promote — a uuid or a market code. |  |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/markets/{id}/readiness
```

** Whether this market can actually trade, and if not, what is missing. Every check runs on every call and comes back with its own severity, so the answer is a diagnosis rather than a yes or a no: a market with no currency registered has nothing to price in and a market with no tax class has nothing to tax with, and both of those fail BLOCKING, which is what turns `ready` false. A check that is merely degraded — no locale of its own, while the tenant declares a fallback_locale that covers for it — fails as a warning and leaves the market serviceable. Resolves the market by uuid OR by market code. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The market — a uuid or a market code. |  |


```http request
GET https://api.revenexx.com/v1/markets/{market_id}/currencies
```

** Every column is an exact-match filter and they combine with AND (?code=EUR); each one is declared as a query parameter above. A `?column=value` this entity does not have is DROPPED rather than refused — the call answers 200 with the unfiltered list — and `filter` echoes what was actually applied, which is the only way to tell that apart from a filter that matched nothing. `market_id` is not among them: the owning market comes from the path and overwrites anything the query says. An unknown but well-formed market lists empty rather than 404 — the parent is filtered on, not verified. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | Exact match on `id`. Primary key of this currency registration. The currency is named by `code` everywhere else. |  |
| code | string | Exact match on `code`. ISO 4217 code, unique per market — one entry in the set of currencies this market TRADES in, as opposed to the single base currency on the market row that its prices are quoted in. The base currency must appear here or the market cannot serve; clone and backfill register it for you. |  |
| is_default | boolean | Exact match on `is_default`. The currency offered first to a buyer who states no preference. At most one per market — a write flagging one takes it from the others — and it should be the market's base currency — readiness reports it as a warning when it is not. |  |
| active | boolean | Exact match on `active`. Whether this currency is offered for new records (default true) — a picker lists `?active=true`. An inactive currency stays on the market and on every record that already carries it, and is no longer offered as the market's booking currency. The market's default currency and its booking currency are always active. |  |
| position | integer | Exact match on `position`. Sort position among this market's currencies, ascending, default 0 — the order a currency switcher lists them in. |  |
| created_at | string | Exact match on `created_at`. When the currency was registered on this market. Set by the database; never writable. |  |
| updated_at | string | Exact match on `updated_at`. When the currency registration was last written. Set by the database on every update; never writable. A currency is changed in place — its default flag and its position move — so this is the column that says when that last happened. |  |
| limit | integer | Page size (default 50, max 200). Out of range is CLAMPED, not refused — ?limit=999 answers 200 with 200 rows, and `page.limit` says so. |  |
| offset | integer | Row offset for pagination (default 0). A negative offset is clamped to 0 rather than refused. |  |
| order | string | Sort as 'column' | 'column.asc' | 'column.desc'. The direction is lower case, and the column has to exist: id, market_id, code, is_default, active, position, created_at, updated_at. |  |


```http request
POST https://api.revenexx.com/v1/markets/{market_id}/currencies
```

** The owning market comes from the path and overrides anything in the body. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| active | boolean | False takes the currency out of the choices for new records; records that already carry it keep it. The default currency cannot be deactivated (409 `default_must_stay_active`), nor the market's booking currency (409 `booking_currency`, naming the market). |  |
| code | string | Upper-case ISO 4217 code (400 `invalid_currency` otherwise — it is not uppercased for you). Unique per market. |  |
| is_default | boolean | Flag this currency as the market's default. The flag MOVES: every other currency of the market loses it in the same call. An inactive currency cannot be flagged (409 `inactive_cannot_be_default`). |  |
| position | integer | Sort position among this market's currencies, ascending, default 0 — the order a currency switcher lists them in. |  |


```http request
DELETE https://api.revenexx.com/v1/markets/{market_id}/currencies/{id}
```

** Scoped to the market in the path — a row belonging to another market is a 404 here, and is never deleted. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | **Required** The currency of a market, by its primary key. A uuid — this route does not resolve a code, so a segment that will not cast is a 400 before any row is read. |  |


```http request
GET https://api.revenexx.com/v1/markets/{market_id}/currencies/{id}
```

** Scoped strictly to the market in the path: a row belonging to another market is a 404 here, never a 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | **Required** The currency of a market, by its primary key. A uuid — this route does not resolve a code, so a segment that will not cast is a 400 before any row is read. |  |


```http request
PUT https://api.revenexx.com/v1/markets/{market_id}/currencies/{id}
```

** Partial: omitted fields keep their value. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | **Required** The currency of a market, by its primary key. A uuid — this route does not resolve a code, so a segment that will not cast is a 400 before any row is read. |  |
| active | boolean | False takes the currency out of the choices for new records; records that already carry it keep it. The default currency cannot be deactivated (409 `default_must_stay_active`), nor the market's booking currency (409 `booking_currency`, naming the market). |  |
| code | string | Upper-case ISO 4217 code (400 `invalid_currency` otherwise — it is not uppercased for you). Unique per market. |  |
| is_default | boolean | Flag this currency as the market's default. The flag MOVES: every other currency of the market loses it in the same call. An inactive currency cannot be flagged (409 `inactive_cannot_be_default`). |  |
| position | integer | Sort position among this market's currencies, ascending, default 0 — the order a currency switcher lists them in. |  |


```http request
GET https://api.revenexx.com/v1/markets/{market_id}/locales
```

** Every column is an exact-match filter and they combine with AND (?code=de-DE); each one is declared as a query parameter above. A `?column=value` this entity does not have is DROPPED rather than refused — the call answers 200 with the unfiltered list — and `filter` echoes what was actually applied, which is the only way to tell that apart from a filter that matched nothing. `market_id` is not among them: the owning market comes from the path and overwrites anything the query says. An unknown but well-formed market lists empty rather than 404 — the parent is filtered on, not verified. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | Exact match on `id`. Primary key of this locale registration. The locale is named by `code` everywhere else. |  |
| code | string | Exact match on `code`. Locale code, language-COUNTRY — the language a storefront renders this market in, and the key a translation is stored under. Unique per market. The app's own seeded value is the tenant's `fallback_locale` setting, whose declared default is de-DE. |  |
| language | string | Exact match on `language`. ISO 639-1 language code — the language half of `code`, stored separately so a client can group markets by language without parsing. |  |
| country | string | Exact match on `country`. ISO 3166-1 alpha-2 country code — the region half of `code`. It is a spelling of the language, not a shipping destination: a market may register de-AT without trading in Austria. |  |
| is_default | boolean | Exact match on `is_default`. The locale a storefront renders this market in when the request asks for none. At most one per market — a write flagging one takes it from the others; where none carries the flag the first by position is used, and `default_locale.source` on the context says which of the two happened. |  |
| position | integer | Exact match on `position`. Sort position among this market's locales, ascending, default 0 — and the tie-break that picks a default when no locale is flagged. |  |
| status | string | Exact match on `status`. 'preparing' while the search index for this language is still being built, 'active' once a storefront may offer it. A storefront offers active locales only, and a preparing locale is never the one `default_locale` renders in. Defaults to active. |  |
| created_at | string | Exact match on `created_at`. When the locale was registered on this market. Set by the database; never writable. |  |
| updated_at | string | Exact match on `updated_at`. When the locale registration was last written. Set by the database on every update; never writable. A locale is changed in place — its default flag and its position move — so this is the column that says when that last happened. |  |
| limit | integer | Page size (default 50, max 200). Out of range is CLAMPED, not refused — ?limit=999 answers 200 with 200 rows, and `page.limit` says so. |  |
| offset | integer | Row offset for pagination (default 0). A negative offset is clamped to 0 rather than refused. |  |
| order | string | Sort as 'column' | 'column.asc' | 'column.desc'. The direction is lower case, and the column has to exist: id, market_id, code, language, country, is_default, position, status, created_at, updated_at. |  |


```http request
POST https://api.revenexx.com/v1/markets/{market_id}/locales
```

** The owning market comes from the path and overrides anything in the body. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| code | string | Locale code, language-COUNTRY: ISO 639-1 lower case, a hyphen, ISO 3166-1 upper case — `de-DE` (400 `invalid_locale_code`). Unique per market. |  |
| country | string | The country half of `code`. Omit it and it is derived from the code; state it and it must agree (400 `locale_code_mismatch`). |  |
| is_default | boolean | Flag this locale as the market's default. The flag MOVES: every other locale of the market loses it in the same call. |  |
| language | string | The language half of `code`. Omit it and it is derived from the code; state it and it must agree (400 `locale_code_mismatch`). |  |
| position | integer | Sort position among this market's locales, ascending, default 0 — and the tie-break that picks a default when no locale is flagged. |  |
| status | string | 'preparing' or 'active' (400 `invalid_locale_status` otherwise); active when a new locale names none. Add a language as preparing, and switch it to active once its search index is ready. |  |


```http request
DELETE https://api.revenexx.com/v1/markets/{market_id}/locales/{id}
```

** Scoped to the market in the path — a row belonging to another market is a 404 here, and is never deleted. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | **Required** The locale of a market, by its primary key. A uuid — this route does not resolve a code, so a segment that will not cast is a 400 before any row is read. |  |


```http request
GET https://api.revenexx.com/v1/markets/{market_id}/locales/{id}
```

** Scoped strictly to the market in the path: a row belonging to another market is a 404 here, never a 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | **Required** The locale of a market, by its primary key. A uuid — this route does not resolve a code, so a segment that will not cast is a 400 before any row is read. |  |


```http request
PUT https://api.revenexx.com/v1/markets/{market_id}/locales/{id}
```

** Partial: omitted fields keep their value. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | **Required** The locale of a market, by its primary key. A uuid — this route does not resolve a code, so a segment that will not cast is a 400 before any row is read. |  |
| code | string | Locale code, language-COUNTRY: ISO 639-1 lower case, a hyphen, ISO 3166-1 upper case — `de-DE` (400 `invalid_locale_code`). Unique per market. |  |
| country | string | The country half of `code`. Omit it and it is derived from the code; state it and it must agree (400 `locale_code_mismatch`). |  |
| is_default | boolean | Flag this locale as the market's default. The flag MOVES: every other locale of the market loses it in the same call. |  |
| language | string | The language half of `code`. Omit it and it is derived from the code; state it and it must agree (400 `locale_code_mismatch`). |  |
| position | integer | Sort position among this market's locales, ascending, default 0 — and the tie-break that picks a default when no locale is flagged. |  |
| status | string | 'preparing' or 'active' (400 `invalid_locale_status` otherwise); active when a new locale names none. Add a language as preparing, and switch it to active once its search index is ready. |  |


```http request
GET https://api.revenexx.com/v1/markets/{market_id}/tax_classes
```

** Every column is an exact-match filter and they combine with AND (?code=standard); each one is declared as a query parameter above. A `?column=value` this entity does not have is DROPPED rather than refused — the call answers 200 with the unfiltered list — and `filter` echoes what was actually applied, which is the only way to tell that apart from a filter that matched nothing. `market_id` is not among them: the owning market comes from the path and overwrites anything the query says. An unknown but well-formed market lists empty rather than 404 — the parent is filtered on, not verified. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | Exact match on `id`. Primary key of this tax class. The class is named by `code` everywhere else, including by other apps. |  |
| code | string | Exact match on `code`. Tax class code, unique per market — the rate bucket a product or a shipping method is assigned to ('standard', 'reduced', 'zero'). Other apps name a class by THIS and by nothing else: there is no foreign key behind it and there cannot be (ADR-0055), which is why the delete route asks the shipping app what still points at the code before removing it. |  |
| name | string | Exact match on `name`. Display name of the rate bucket, in the operator's own language. |  |
| labels | string | Exact match on `labels`. Exact whole-document equality on the jsonb: the value is a whole JSON document and has to match every key, so this is not a path or a containment query. Key order and whitespace are irrelevant — the comparison is semantic. A value that does not parse as JSON is refused with 400 `invalid_value` rather than answered with zero rows. Localized display names for storefronts and invoices, keyed by locale: a flat {locale: label} map, one level deep, string values. The key to write is the `locale_policy.write` from GET /markets/{id}/context, exactly as for a market's labels. Null means nothing is translated and `name` is all there is. |  |
| rate | number | Exact match on `rate`. Tax rate in PERCENT, 0–100 (default 0) — 20 means 20 %, not 0.2. Whether a stored price already contains it is a separate question, answered per market by `pricing.tax_basis` on the context. |  |
| is_default | boolean | Exact match on `is_default`. The class applied to a line that names none. At most one per market — a write flagging one takes it from the others. A market that stores GROSS prices and marks no default cannot break those prices back down into net, which is why readiness turns that combination from a warning into a blocking failure. |  |
| active | boolean | Exact match on `active`. Whether this class is offered for new records (default true). An inactive class stays valid wherever it is already named — it keeps its rate, the context still lists it, and a product or shipping method pointing at it keeps resolving — but a picker for a new record lists `?active=true` and leaves it out. The default class is always active. |  |
| position | integer | Exact match on `position`. Sort position among this market's tax classes, ascending, default 0 — and the tie-break that picks a class when none is flagged default. |  |
| created_at | string | Exact match on `created_at`. When the tax class was created on this market. Set by the database; never writable. |  |
| updated_at | string | Exact match on `updated_at`. When the tax class was last written. Set by the database on every update; never writable. |  |
| limit | integer | Page size (default 50, max 200). Out of range is CLAMPED, not refused — ?limit=999 answers 200 with 200 rows, and `page.limit` says so. |  |
| offset | integer | Row offset for pagination (default 0). A negative offset is clamped to 0 rather than refused. |  |
| order | string | Sort as 'column' | 'column.asc' | 'column.desc'. The direction is lower case, and the column has to exist: id, market_id, code, name, labels, rate, is_default, active, position, created_at, updated_at. |  |


```http request
POST https://api.revenexx.com/v1/markets/{market_id}/tax_classes
```

** The owning market comes from the path and overrides anything in the body. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| active | boolean | False takes the class out of the choices for new records; records that already name it keep it. The default class cannot be deactivated (409 `default_must_stay_active`) — make another class the default first. |  |
| code | string | Tax class code, unique per market — the rate bucket a product or a shipping method is assigned to ('standard', 'reduced', 'zero'). Other apps name a class by THIS and by nothing else: there is no foreign key behind it and there cannot be (ADR-0055), which is why the delete route asks the shipping app what still points at the code before removing it. |  |
| is_default | boolean | Flag this class as the market's default. The flag MOVES: every other tax class of the market loses it in the same call. An inactive class cannot be flagged (409 `inactive_cannot_be_default`). |  |
| labels | object | Localized display names for storefronts and invoices, keyed by locale: a flat {locale: label} map, one level deep, string values. The key to write is the `locale_policy.write` from GET /markets/{id}/context, exactly as for a market's labels. Null means nothing is translated and `name` is all there is. |  |
| name | string | Display name of the rate bucket, in the operator's own language. |  |
| position | integer | Sort position among this market's tax classes, ascending, default 0 — and the tie-break that picks a class when none is flagged default. |  |
| rate | number | Tax rate in PERCENT, 0–100 (default 0) — 20 means 20 %, not 0.2. Whether a stored price already contains it is a separate question, answered per market by `pricing.tax_basis` on the context. |  |


```http request
DELETE https://api.revenexx.com/v1/markets/{market_id}/tax_classes/{id}
```

** Refused with a 409 (`tax_class_in_use`) for as long as another app still points at this tax class by its code. A tax class is the source of record for a rate, and other apps name it by CODE with no foreign key behind it — a cross-app FK is what ADR-0055 forbids. So this asks shipping, products and payments what still uses the code (shipping.tax-classes.usage, products.tax-classes.usage, payments.tax-classes.usage), each in the class's own market (`x-revenexx-market`, never the caller's), and answers 409 with the counts and the first few names per app rather than leaving records quoting a rate nobody defines. The check FAILS OPEN: an app that is not installed, does not answer yet, or is unreachable does not stop the delete, and 'usage_checked' says whether every app answered. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | **Required** The tax class of a market, by its primary key. A uuid — this route does not resolve a code, so a segment that will not cast is a 400 before any row is read. |  |


```http request
GET https://api.revenexx.com/v1/markets/{market_id}/tax_classes/{id}
```

** Scoped strictly to the market in the path: a row belonging to another market is a 404 here, never a 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | **Required** The tax class of a market, by its primary key. A uuid — this route does not resolve a code, so a segment that will not cast is a 400 before any row is read. |  |


```http request
PUT https://api.revenexx.com/v1/markets/{market_id}/tax_classes/{id}
```

** Partial: omitted fields keep their value. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| market_id | string | **Required** The owning market. A uuid — this route does not accept a market code. An unknown market lists empty rather than 404. |  |
| id | string | **Required** The tax class of a market, by its primary key. A uuid — this route does not resolve a code, so a segment that will not cast is a 400 before any row is read. |  |
| active | boolean | False takes the class out of the choices for new records; records that already name it keep it. The default class cannot be deactivated (409 `default_must_stay_active`) — make another class the default first. |  |
| code | string | Tax class code, unique per market — the rate bucket a product or a shipping method is assigned to ('standard', 'reduced', 'zero'). Other apps name a class by THIS and by nothing else: there is no foreign key behind it and there cannot be (ADR-0055), which is why the delete route asks the shipping app what still points at the code before removing it. |  |
| is_default | boolean | Flag this class as the market's default. The flag MOVES: every other tax class of the market loses it in the same call. An inactive class cannot be flagged (409 `inactive_cannot_be_default`). |  |
| labels | object | Localized display names for storefronts and invoices, keyed by locale: a flat {locale: label} map, one level deep, string values. The key to write is the `locale_policy.write` from GET /markets/{id}/context, exactly as for a market's labels. Null means nothing is translated and `name` is all there is. |  |
| name | string | Display name of the rate bucket, in the operator's own language. |  |
| position | integer | Sort position among this market's tax classes, ascending, default 0 — and the tie-break that picks a class when none is flagged default. |  |
| rate | number | Tax rate in PERCENT, 0–100 (default 0) — 20 means 20 %, not 0.2. Whether a stored price already contains it is a separate question, answered per market by `pricing.tax_basis` on the context. |  |

