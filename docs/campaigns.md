# Campaigns Service


```http request
GET https://api.revenexx.com/v1/campaigns/campaigns
```

** Every campaign of this tenant. Filter `?effective_state=running` for what runs now, `?utm_campaign=` to resolve the campaign a tracked landing names, `?audience_id=` for the campaigns that speak to an audience (its „Wo verwendet“): every campaign naming it among its `audience_ids`, with the usual paging, total and other filters, and `audience_id` echoed in `filter`. A version without this filter refuses it with 400 `unknown_filter`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| trashed | string | `exclude` (default) leaves the trash out, `only` is the trash itself, `include` lists both. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| code | string | Keep only rows whose `code` equals this. |  |
| name | string | Keep only rows whose `name` equals this. |  |
| description | string | Keep only rows whose `description` equals this. |  |
| status | string | Keep only rows whose `status` equals this. |  |
| effective_state | string | Keep only rows whose `effective_state` equals this. |  |
| start_missed | string | Keep only rows whose `start_missed` equals this. |  |
| owner_id | string | Keep only rows whose `owner_id` equals this. |  |
| first_audience_id | string | Keep only rows whose `first_audience_id` equals this. |  |
| utm_campaign | string | Keep only rows whose `utm_campaign` equals this. |  |
| goal_metric | string | Keep only rows whose `goal_metric` equals this. |  |
| currency | string | Keep only rows whose `currency` equals this. |  |
| attribution_model | string | Keep only rows whose `attribution_model` equals this. |  |
| compare_campaign_id | string | Keep only rows whose `compare_campaign_id` equals this. |  |
| orders_count | string | Keep only rows whose `orders_count` equals this. |  |
| external_id | string | Keep only rows whose `external_id` equals this. |  |
| deleted_by | string | Keep only rows whose `deleted_by` equals this. |  |
| deleted_by_id | string | Keep only rows whose `deleted_by_id` equals this. |  |
| trash_batch | string | Keep only rows whose `trash_batch` equals this. |  |
| purge_blocked_reason | string | Keep only rows whose `purge_blocked_reason` equals this. |  |
| audience_id | string | Keep only the campaigns that name this audience among their `audience_ids`. Echoed in `filter`. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/campaigns
```

** Creates a campaign, as a `draft` unless the body sets another `status`. `name` is required, and a missing `code` is made from the name. A code or UTM value another campaign holds is refused with 409 `code_taken` or `utm_taken`, or `in_trash` when that campaign is in the trash. A `compare_campaign_id` that names no campaign is refused with 400 `unknown_campaign`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| attribution_model | string | The attribution model this campaign is judged by: first_touch, last_touch, linear or time_decay. Empty means the tenant default. The mirrored figures and a performance read without `?model=` follow it. |  |
| audience_ids | any | The audiences the campaign speaks to, as a list of audience ids of the audiences app, all of equal rank. Duplicates are dropped and an empty list is stored as null. Its reach is read in `GET /campaigns/campaigns/{id}/workspace`, and mails, automations and promotions created from the campaign start with them. |  |
| code | string | The short identifier a marketer recognises the campaign by. Unique per tenant. Made from the name when a create leaves it out (`Frühjahrsaktion 2027` becomes `FRUEHJAHRSAKTION-2027`, then `-2`, `-3` while taken); an update that empties it makes it again. |  |
| compare_campaign_id | string | The campaign this one is compared with in its results, e.g. last year's edition. Empty means the latest campaign that ended before this one started. |  |
| currency | string | The currency the budget and the revenue figures are stated in. |  |
| description | string | What the campaign is for, in the marketer own words. |  |
| ends_at | string | When the window closes. Empty means open-ended. Never before `starts_at`. |  |
| external_id | string | The key of this record in the system that leads it — a marketing tool, an ERP, an ad platform. Unique per tenant when set; an import matches on it. |  |
| external_refs | any | Every OTHER system that knows this record, keyed by system name. `external_id` is the leading system; this is the rest. Not a query parameter: a jsonb column is compared as a whole document. |  |
| goal_metric | string | The one figure the campaign is judged by: revenue, orders, redemptions, leads, subscriptions or clicks. |  |
| goal_value | number | The target for `goal_metric`. Needs a metric. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| name | string | What the campaign is called, e.g. Black Week 2026. |  |
| owner_id | string | Who is responsible: a sales-rep code or a platform user. |  |
| source_data | any | The source system's own view of the record as the last sync saw it, kept for reconciliation. Nothing in this app reads it. |  |
| source_synced_at | string | When a sync last wrote this record from its source system. Null for a record only ever kept here. |  |
| starts_at | string | When the campaign window opens. Empty means it runs from its release. |  |
| status | string | What the marketer set: `draft`, `active` (released), `completed` or `archived`. What the campaign is doing right now also depends on its window — read `effective_state`. |  |
| tags | any | Free labels a marketer groups campaigns by, as a list of words. |  |
| utm_campaign | string | The value a tracked link carries as utm_campaign, lower case. Unique per tenant; an order arriving with it is credited to this campaign. Filter `?utm_campaign=` to resolve a campaign from a landing. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/campaigns/trash/empty
```

** Every campaign in the trash is deleted for good on its own terms. One that something still blocks stays in the trash and is named with its reason, so a partial success says exactly what remained. Not for a storefront contact. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
POST https://api.revenexx.com/v1/campaigns/campaigns/trash/purge
```

** What the nightly purge does, callable by hand: every campaign in the trash for longer than the tenant trash retention (90 days unless the tenant set another) is deleted for good through the same rules as a second delete. A blocked one stays and carries its reason. When the retention cannot be read, nothing is deleted. Also the cron schedule. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
DELETE https://api.revenexx.com/v1/campaigns/campaigns/{id}
```

** The first DELETE moves the campaign into the trash: it stays, with everything hanging off it, and counts nowhere until it is restored. A campaign with attribution facts or touches is refused (`trash_blocked`, blocker `campaign_in_use`) — archive it instead; one still holding assets is not deleted for good (`delete_blocked`, blocker `campaign_has_assets`). A DELETE on a campaign already in the trash deletes it for good — refused while something still needs it, and not for a storefront contact. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/campaigns/campaigns/{id}
```

** Returns one campaign with its effective state, budget totals and result figures. A campaign in the trash is still returned, with `deleted_at` set. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/campaigns/campaigns/{id}
```

** Changes the fields the body names; fields the app keeps itself are ignored. The effective state is read again against the window, and a new goal or attribution model recalculates the result figures. An emptied `code` is made again from the name, and a code or UTM value held by another campaign is refused with 409. A campaign in the trash is refused with 409 `in_trash`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| attribution_model | string | The attribution model this campaign is judged by: first_touch, last_touch, linear or time_decay. Empty means the tenant default. The mirrored figures and a performance read without `?model=` follow it. |  |
| audience_ids | any | The audiences the campaign speaks to, as a list of audience ids of the audiences app, all of equal rank. Duplicates are dropped and an empty list is stored as null. Its reach is read in `GET /campaigns/campaigns/{id}/workspace`, and mails, automations and promotions created from the campaign start with them. |  |
| code | string | The short identifier a marketer recognises the campaign by. Unique per tenant. Made from the name when a create leaves it out (`Frühjahrsaktion 2027` becomes `FRUEHJAHRSAKTION-2027`, then `-2`, `-3` while taken); an update that empties it makes it again. |  |
| compare_campaign_id | string | The campaign this one is compared with in its results, e.g. last year's edition. Empty means the latest campaign that ended before this one started. |  |
| currency | string | The currency the budget and the revenue figures are stated in. |  |
| description | string | What the campaign is for, in the marketer own words. |  |
| ends_at | string | When the window closes. Empty means open-ended. Never before `starts_at`. |  |
| external_id | string | The key of this record in the system that leads it — a marketing tool, an ERP, an ad platform. Unique per tenant when set; an import matches on it. |  |
| external_refs | any | Every OTHER system that knows this record, keyed by system name. `external_id` is the leading system; this is the rest. Not a query parameter: a jsonb column is compared as a whole document. |  |
| goal_metric | string | The one figure the campaign is judged by: revenue, orders, redemptions, leads, subscriptions or clicks. |  |
| goal_value | number | The target for `goal_metric`. Needs a metric. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| name | string | What the campaign is called, e.g. Black Week 2026. |  |
| owner_id | string | Who is responsible: a sales-rep code or a platform user. |  |
| source_data | any | The source system's own view of the record as the last sync saw it, kept for reconciliation. Nothing in this app reads it. |  |
| source_synced_at | string | When a sync last wrote this record from its source system. Null for a record only ever kept here. |  |
| starts_at | string | When the campaign window opens. Empty means it runs from its release. |  |
| status | string | What the marketer set: `draft`, `active` (released), `completed` or `archived`. What the campaign is doing right now also depends on its window — read `effective_state`. |  |
| tags | any | Free labels a marketer groups campaigns by, as a list of words. |  |
| utm_campaign | string | The value a tracked link carries as utm_campaign, lower case. Unique per tenant; an order arriving with it is credited to this campaign. Filter `?utm_campaign=` to resolve a campaign from a landing. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/campaigns/{id}/attach
```

** Claims a promotion, mailing, journey or form by writing the campaign id into its own campaign_ref through the owning app, and records the asset here. Pages and ad campaigns are recorded here only. Attaching what is already attached to this campaign answers the existing row. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| ad_campaign_link_id | string | Shorthand for an ad campaign link of the ads app. |  |
| asset_app | string | The app that owns the asset. |  |
| asset_entity | string | The kind of record in that app. Defaults per app: promotions, mailings, journeys, forms, pages, ad_campaign_links. |  |
| asset_id | string | The asset id in its own app. |  |
| form_id | string | Shorthand for a form. |  |
| journey_id | string | Shorthand for an automation. |  |
| label | string | What to call the asset here. Defaults to its own name. |  |
| library_item_id | string | Shorthand for a page library item, such as a pop-up. |  |
| mailing_id | string | Shorthand for a marketing mail. |  |
| page_id | string | Shorthand for a page. |  |
| promotion_id | string | Shorthand for a promotion. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/campaigns/{id}/collect
```

** Reads promotions, mailings, journeys and forms filtered by `campaign_ref` and makes the asset rows follow them: an asset that names this campaign gets a row (moved here from another campaign if needed), a row whose asset no longer names it is released. Pages and ad campaigns are untouched. Idempotent; the hourly `sweep-attribution` run does the same for every campaign that is not archived. An app that did not answer is `false` in `sources` and changes nothing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/campaigns/campaigns/{id}/detach
```

** Clears the campaign_ref on the asset, if it still names this campaign, and removes the asset row. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| ad_campaign_link_id | string | Shorthand for an ad campaign link of the ads app. |  |
| asset_app | string | The app that owns the asset. |  |
| asset_entity | string | The kind of record in that app. Defaults per app: promotions, mailings, journeys, forms, pages, ad_campaign_links. |  |
| asset_id | string | The asset id in its own app. |  |
| form_id | string | Shorthand for a form. |  |
| journey_id | string | Shorthand for an automation. |  |
| label | string | What to call the asset here. Defaults to its own name. |  |
| library_item_id | string | Shorthand for a page library item, such as a pop-up. |  |
| mailing_id | string | Shorthand for a marketing mail. |  |
| page_id | string | Shorthand for a page. |  |
| promotion_id | string | Shorthand for a promotion. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/campaigns/{id}/links
```

** Adds utm_source (default from the settings), utm_medium, utm_campaign and optionally utm_content and utm_term to a URL, replacing UTM values it already carried. A campaign without a UTM value gets its code slug the first time. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| content | string | Tells two links of one campaign apart. |  |
| medium | string | The channel the link travels in, e.g. email, social, print. |  |
| source | string | Overrides the default source. |  |
| term | string | A paid search term. |  |
| url | string | The absolute http(s) address to tag. |  |


```http request
GET https://api.revenexx.com/v1/campaigns/campaigns/{id}/performance
```

** Revenue and orders under the chosen model (first touch, last touch, linear or time decay; the campaign own model, else the tenant default), returns netted out; the same under every model in `by_model`; redemptions, clicks, impressions, subscriptions and leads; goal progress; budget planned and spent with return on ad spend; the same figures per attached asset, a form with its submissions and a page with its views instead of revenue (`metric`, `count`), listed after the revenue ranking. `results`, `goal_rows`, `budget_rows` and `asset_rows` carry the same figures as rows of label and value, worded and formatted in the caller language (Accept-Language; German unless English is asked for); `days` carries clicks, redemptions, sign-ups and credited orders per day. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| model | string | Attribution model. Defaults to the campaign own model, else the tenant setting. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/campaigns/{id}/restore
```

** Clears the trash marks on the campaign. Its parts were never touched, so they come back with it, in the state it was in. The same right as deleting. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/campaigns/campaigns/{id}/results
```

** Revenue with goal progress and pace (`on_track`, `behind`; `reached`, `missed` once ended), compared with the campaign named in `compare_campaign_id`, else the latest one that ended before this one started — over the same number of days while this one runs, as a whole afterwards. Orders and the average order. Revenue per euro of budget, with how much of the spend the ads app booked. `channels` is what brought the most: each attached mail, automation and promotion, the ad campaigns together with their costs and what came back per euro, and revenue through links and the shop, the most revenue first; after them each attached form with its submissions and each page with its views (`metric`, `count`), outside the revenue ranking — never as 0 €. `view` names the way revenue is counted in one plain sentence, with the other ways and their revenue. Before the start `started` is false and the rows are empty. `headline_rows`, `channel_rows` and `view_rows` carry the same as rows worded in the caller language. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| model | string | The way revenue is counted. Defaults to the campaign own, else the tenant setting. |  |


```http request
GET https://api.revenexx.com/v1/campaigns/campaigns/{id}/workspace
```

** The campaign as a workspace. `steps` are goal, audience, channels, schedule and result, each `done`, `current` (the first with a gap), `open`, `blocked` (nobody reachable, an app did not answer, a missed start) or `pending` (the result before the start) with a value, a hint and the tab it opens; `next` is the next step with one button, `ready` and `items` the readiness check. `open_points` lists every gap in step order, `next_step` is the first, `can_start` says there is none. `audience` is the reach of the campaign audiences: the union of their members without duplicates, `reachable` counting only members the audiences app marks as allowed to receive marketing; `null` when the audiences app did not answer, `exact: false` when one audience was too large to read whole. `channels` lists every mail, automation, promotion and form that names the campaign in its own app (attached here or not), every page attached here and every ad campaign the ads app maps to it, each with its date and a state (`ready`, `open`, `running`, `done`, `unknown`); a draft mail is judged by the mailings app own check (at most ten per read). Ad rows carry the spend the ads app booked. `prefill` is what a channel created from the campaign starts with. `step_rows`, `open_rows`, `audience_rows` and `channel_rows` carry the same as rows worded in the caller language (Accept-Language; German unless English is asked for). Writes nothing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/campaigns/summary
```

** For the Cockpit marketing start page „Was steht an?“: the campaigns running now (with how many start in the window) and those that ended this month (with how many reached their goal) as KPIs; a draft whose window has opened and tasks past their due date as attention; campaign starts and ends and due tasks in the window as upcoming. States are read against now. Archived and trashed campaigns are left out. Plain strings in the language of `lang` or Accept-Language. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| lang | string | Language of the texts; Accept-Language otherwise (de unless en). |  |
| from | string | Start of the start page window; today by default. |  |
| to | string | End of the start page window, the whole day; 14 days after today by default. |  |
| market | string | Only campaigns in this market, or in no market. |  |

