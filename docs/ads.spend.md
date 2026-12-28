# AdsSpend Service


```http request
GET https://api.revenexx.com/v1/ads/accounts/{id}/figures
```

** Spend per day, clicks and consented conversions per day, from the first active day to the last with every day between, at most the latest 60; and spend per ad campaign, largest first. Spend in the account's currency only; words in the caller's language. Reads only. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The ad account. |  |


```http request
GET https://api.revenexx.com/v1/ads/campaigns/spend
```

** The same figures for up to 100 campaigns at once, for a list: one item per requested id in request order, zeros when a campaign has no spend. Reads only. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| campaign_ids | string | **Required** Comma-separated campaign ids, at most 100. |  |
| from | string | First day counted (inclusive). |  |
| to | string | Last day counted (inclusive). |  |


```http request
GET https://api.revenexx.com/v1/ads/campaigns/{campaign_id}/roas
```

** Revenue as campaigns attributes it under the model, divided by the ad spend booked here in the campaign's currency, with spend per platform. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| campaign_id | string | **Required** The campaign. |  |
| model | string | Default last_touch. |  |


```http request
GET https://api.revenexx.com/v1/ads/campaigns/{campaign_id}/spend
```

** The ad channel of a campaign: imported spend, impressions and clicks per platform and currency, largest first, with the days still waiting to be booked; totals in the currency with the most spend; and whether any ad account is connected. Reads only, never calls campaigns. An unknown campaign answers zeros. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| campaign_id | string | **Required** The campaign. |  |
| from | string | First day counted (inclusive). |  |
| to | string | Last day counted (inclusive). |  |


```http request
GET https://api.revenexx.com/v1/ads/spend
```

** Filter `?campaign_id=`, `?ad_account_id=`, `?booking_state=unlinked`, `?spend_date=`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| ad_account_id | string | Keep only rows whose `ad_account_id` equals this. |  |
| external_campaign_id | string | Keep only rows whose `external_campaign_id` equals this. |  |
| link_id | string | Keep only rows whose `link_id` equals this. |  |
| campaign_id | string | Keep only rows whose `campaign_id` equals this. |  |
| platform | string | Keep only rows whose `platform` equals this. |  |
| spend_date | string | Keep only rows whose `spend_date` equals this. |  |
| currency | string | Keep only rows whose `currency` equals this. |  |
| impressions | string | Keep only rows whose `impressions` equals this. |  |
| clicks | string | Keep only rows whose `clicks` equals this. |  |
| booking_state | string | Keep only rows whose `booking_state` equals this. |  |
| booking_error | string | Keep only rows whose `booking_error` equals this. |  |


```http request
POST https://api.revenexx.com/v1/ads/spend
```

** Called by the daily spend workflow. Each row is kept per account, ad campaign and day; a second import of a day replaces it. Mapped spend is booked into the campaign budget, summed per campaign, platform and day. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| rows | array |  |  |


```http request
GET https://api.revenexx.com/v1/ads/spend/{id}
```

** Returns the imported spend of one ad campaign on one day, with its budget booking state. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/ads/summary
```

** For the Cockpit's marketing start page „Was steht an?“: the ad campaigns with spend in the month and that spend (money in the currency with the most spend days — amounts in different currencies are never compared — other currencies named in `sub`; a month without spend takes the currency most ad accounts bill in, and with no account the figure is a plain 0) as KPIs; ad accounts outside the trash reporting a connection error, and ad campaigns whose spend (above 0) waits for a campaign mapping, as something that needs attention. Spend is as fresh as the last daily import. Reads only. Plain strings in the language of `lang` or Accept-Language (de unless en). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| lang | string | Language of the texts; Accept-Language otherwise. |  |
| from | string | Start of the start page's window; its month is the month the spend is summed for (default: this month). |  |
| to | string | End of the start page's window; not used. |  |

