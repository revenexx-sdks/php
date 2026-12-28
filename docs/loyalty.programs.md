# LoyaltyPrograms Service


```http request
GET https://api.revenexx.com/v1/loyalty/programs
```

** Every programme of this tenant. Filter `?kind=turnover_bonus` for the B2B bonus programmes, `?active=true` for those running. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| trashed | string | `exclude` (default) leaves the trash out, `only` is the trash itself, `include` lists both. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| code | string | Keep only rows whose `code` equals this. |  |
| description | string | Keep only rows whose `description` equals this. |  |
| kind | string | Keep only rows whose `kind` equals this. |  |
| holder | string | Keep only rows whose `holder` equals this. |  |
| currency | string | Keep only rows whose `currency` equals this. |  |
| period | string | Keep only rows whose `period` equals this. |  |
| auto_enroll | string | Keep only rows whose `auto_enroll` equals this. |  |
| active | string | Keep only rows whose `active` equals this. |  |
| member_count | string | Keep only rows whose `member_count` equals this. |  |
| external_id | string | Keep only rows whose `external_id` equals this. |  |
| deleted_by | string | Keep only rows whose `deleted_by` equals this. |  |
| deleted_by_id | string | Keep only rows whose `deleted_by_id` equals this. |  |
| trash_batch | string | Keep only rows whose `trash_batch` equals this. |  |
| purge_blocked_reason | string | Keep only rows whose `purge_blocked_reason` equals this. |  |


```http request
POST https://api.revenexx.com/v1/loyalty/programs
```

** Creates a programme. `labels` and `kind` are required, and a `points` programme needs a `holder`; a `turnover_bonus` programme defaults to `organization` and `calendar_year`. Without a `code` one is made from the name. The currency defaults to `EUR`, and the programme is switched off unless `active` is true. A code that is taken is refused with 409 `code_taken`, or `in_trash` when a programme in the trash holds it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Switched on. A switched-off row stays for its history and is not offered. |  |
| auto_enroll | boolean | When on, a customer becomes a member with their first credited order (and a contact on registration), without being enrolled by hand. |  |
| code | string | The short identifier of the programme, unique per tenant, e.g. premium or club. |  |
| currency | string | The currency thresholds and bonuses are stated in. |  |
| description | string | What it is, in the merchant own words. |  |
| external_id | string | The key of this record in the system that leads it — a marketing tool, an ERP, an ad platform. Unique per tenant when set; an import matches on it. |  |
| external_refs | any | Every OTHER system that knows this record, keyed by system name. `external_id` is the leading system; this is the rest. Not a query parameter: a jsonb column is compared as a whole document. |  |
| holder | string | Who collects: `contact` (one person) or `organization` (a company whose orders all count together). A turnover bonus is always `organization`. Fixed once created. |  |
| kind | string | `points` (points per order, rewards) or `turnover_bonus` (a yearly bonus agreement per company). Fixed once created. |  |
| labels | any | What it is called, as `{ de, en }`. A bare string is taken for both. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| period | string | The window tiers are measured over: `calendar_year` (resets on 1 January), `rolling_12m`, `anniversary` (resets on the day the member joined) or `never` (all points ever earned). Left out on create, a points programme takes the tenant setting `tier_reset`. A turnover bonus runs per calendar year. |  |
| source_data | any | The source system's own view of the record as the last sync saw it, kept for reconciliation. Nothing in this app reads it. |  |
| source_synced_at | string | When a sync last wrote this record from its source system. Null for a record only ever kept here. |  |


```http request
POST https://api.revenexx.com/v1/loyalty/programs/trash/empty
```

** Every programme in the trash is deleted for good on its own terms. One that something still blocks stays in the trash and is named with its reason, so a partial success says exactly what remained. Not for a storefront contact. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
POST https://api.revenexx.com/v1/loyalty/programs/trash/purge
```

** What the nightly purge does, callable by hand: every programme in the trash for longer than the tenant trash retention (90 days unless the tenant set another) is deleted for good through the same rules as a second delete. A blocked one stays and carries its reason. When the retention cannot be read, nothing is deleted. Also the cron schedule. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
DELETE https://api.revenexx.com/v1/loyalty/programs/{id}
```

** The first DELETE moves the programme into the trash: it stays, with everything hanging off it, and counts nowhere until it is restored. A programme with members or agreements is refused (`trash_blocked`, blocker `has_members`) — deactivate it instead. Its tiers and rewards go into the trash with it and come back with it. A DELETE on a programme already in the trash deletes it for good — refused while something still needs it, and not for a storefront contact. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/loyalty/programs/{id}
```

** Returns one programme. A programme in the trash is still returned, with `deleted_at` set. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/loyalty/programs/{id}
```

** Changes the fields the body names. `kind` and `holder` cannot change (400 `kind_fixed`), and `member_count` is ignored. Switching the programme on runs the same checks as the start operation and is refused with 422 `no_tiers` or `not_ready`. A code that is taken answers 409 `code_taken`. A record in the trash is refused with 409 `in_trash`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| active | boolean | Switched on. A switched-off row stays for its history and is not offered. |  |
| auto_enroll | boolean | When on, a customer becomes a member with their first credited order (and a contact on registration), without being enrolled by hand. |  |
| code | string | The short identifier of the programme, unique per tenant, e.g. premium or club. |  |
| currency | string | The currency thresholds and bonuses are stated in. |  |
| description | string | What it is, in the merchant own words. |  |
| external_id | string | The key of this record in the system that leads it — a marketing tool, an ERP, an ad platform. Unique per tenant when set; an import matches on it. |  |
| external_refs | any | Every OTHER system that knows this record, keyed by system name. `external_id` is the leading system; this is the rest. Not a query parameter: a jsonb column is compared as a whole document. |  |
| holder | string | Who collects: `contact` (one person) or `organization` (a company whose orders all count together). A turnover bonus is always `organization`. Fixed once created. |  |
| kind | string | `points` (points per order, rewards) or `turnover_bonus` (a yearly bonus agreement per company). Fixed once created. |  |
| labels | any | What it is called, as `{ de, en }`. A bare string is taken for both. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| period | string | The window tiers are measured over: `calendar_year` (resets on 1 January), `rolling_12m`, `anniversary` (resets on the day the member joined) or `never` (all points ever earned). Left out on create, a points programme takes the tenant setting `tier_reset`. A turnover bonus runs per calendar year. |  |
| source_data | any | The source system's own view of the record as the last sync saw it, kept for reconciliation. Nothing in this app reads it. |  |
| source_synced_at | string | When a sync last wrote this record from its source system. Null for a record only ever kept here. |  |


```http request
GET https://api.revenexx.com/v1/loyalty/programs/{id}/checklist
```

** "Startklar?": one item per thing a running programme needs — kind and participants, currency, an active tier, a threshold above the entry tier, a bonus percentage on every turnover tier, rewards for a points programme, members or enrolment by first order, the bonus year. `state` is `ok`, `error` (blocks the start), `warning` (does not block) or `unknown`; an unset value is never `ok`. Every gap carries one `action` `{ label, route }` to the form that fills it. Texts in the caller's language. The start route refuses with the same blocking items. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/loyalty/programs/{id}/figures
```

** Active members per tier, the highest tier first and members without a tier last, each with its share; the total is a `footer` row. No active member answers no rows. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/loyalty/programs/{id}/near-next-tier
```

** The same reading as the preview, as rows: every holder whose distance to the next tier is within the gap, closest first (`order=gap.asc`, the default); `order=figure.desc` puts the biggest first. The source an audience reads for "just below the next tier" — the company or the person, its figure, the next tier and what is missing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| period | string | The calendar year whose orders are read, from 2000 to this year (default: this year). Ignored by a points programme measuring over the last twelve months or over all time. |  |
| gap | number | How far below the next tier counts as near. Default: within 20 % of its threshold. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by what is missing (`gap`, the default, closest first) or by the figure; `.asc` or `.desc`. |  |


```http request
POST https://api.revenexx.com/v1/loyalty/programs/{id}/open-period
```

** Opens one agreement per active member for the year (default: this year), each with its base derived from last year. Members who already have one keep it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| period | string | The calendar year, e.g. 2027. |  |


```http request
GET https://api.revenexx.com/v1/loyalty/programs/{id}/preview
```

** Reads the shop's credited orders of the programme's window from the orders app — one calendar year, or for a points programme measuring over the last twelve months or over all time that window — adds them up per holder (the company of a company programme, the person of a person programme) and puts every holder against the tier ladder with the arithmetic the running programme uses. Turnover counts for a turnover bonus, points (per order: net turnover × the tenant's points rate, floored, no multipliers) for a points programme; an order with no net turnover counts for nothing, and every completed return takes back its share of its order. A tier measured against last year takes each company's base as an agreement opened today would: last year's closed agreement, else last year's completed orders; a company without any reaches only the entry tier. Answers in the caller's language: `tiers` as bar rows (holders per tier, the threshold and what customers get in `sub`), `summary` as label → sentence pairs (the programme explained in customer language, the basis, the expected cost, the holders just below the next tier). Writes nothing — no membership, no agreement. `basis.partial` says the read stopped at its page cap and the figures are a lower bound. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| period | string | The calendar year whose orders are read, from 2000 to this year (default: this year, up to today). A points programme measuring over the last twelve months or over all time reads that instead and ignores it. |  |
| gap | number | How far below the next tier counts as near, in the programme's unit (money or points). Default: within 20 % of the next tier's threshold. |  |


```http request
POST https://api.revenexx.com/v1/loyalty/programs/{id}/restore
```

** Clears the trash marks on the programme. Its parts were never touched, so they come back with it, in the state it was in. The same right as deleting. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
POST https://api.revenexx.com/v1/loyalty/programs/{id}/start
```

** Switches the programme on and says in words what happens now (members collect from now on; a turnover bonus needs its year opened). Refused while the checklist has a blocking item. Starting a running programme changes nothing and says so. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/loyalty/summary
```

** For the Cockpit's marketing start page „Was steht an?“: the programmes switched on and outside the trash, their active members and — where a points programme exists — the points earned this month (orders and awards) as KPIs; yearly bonuses calculated and waiting for approval as something that needs attention. Reads only; not cut by market. Plain strings in the language of `lang` or Accept-Language (de unless en). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| lang | string | Language of the texts; Accept-Language otherwise. |  |
| from | string | Start of the start page's window; its month is the month the points are counted for (default: this month). |  |
| to | string | End of the start page's window; not used. |  |

