# CampaignsBudgets Service


```http request
GET https://api.revenexx.com/v1/campaigns/budgets
```

** List budget lines **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| campaign_id | string | Keep only rows whose `campaign_id` equals this. |  |
| line | string | Keep only rows whose `line` equals this. |  |
| currency | string | Keep only rows whose `currency` equals this. |  |
| source | string | Keep only rows whose `source` equals this. |  |
| platform | string | Keep only rows whose `platform` equals this. |  |
| notes | string | Keep only rows whose `notes` equals this. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/budgets
```

** Adds a budget line, entered by hand, to a campaign, and updates the budget totals of the campaign. `campaign_id` and `line` are required, and `currency` defaults to the currency of the campaign. A line name the campaign already uses is refused with 409 `line_taken`. A body that names a `platform` or the source `ads` is refused with 409 `budget_line_from_ads`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| campaign_id | string | The campaign this row belongs to. |  |
| currency | string | Three-letter currency code, e.g. EUR. |  |
| line | string | The name of the line, unique within the campaign, e.g. Print or ads:meta. |  |
| notes | string | Anything worth saying about the line. |  |
| planned | number | Money planned for this line. |  |
| spent | number | Money spent. For a line fed by ad spend, the sum of the booked days. |  |


```http request
DELETE https://api.revenexx.com/v1/campaigns/budgets/{id}
```

** Removes a budget line for good and updates the budget totals of the campaign. A line fed by ad spend is refused with 409 `budget_line_from_ads`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/campaigns/budgets/{id}
```

** Returns one budget line with its planned and spent amounts. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/campaigns/budgets/{id}
```

** Changes the fields the body names and updates the budget totals of the campaign. A line fed by ad spend is refused with 409 `budget_line_from_ads`. A budget line cannot move to another campaign (400), and `planned` and `spent` cannot be negative (400). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| campaign_id | string | The campaign this row belongs to. |  |
| currency | string | Three-letter currency code, e.g. EUR. |  |
| line | string | The name of the line, unique within the campaign, e.g. Print or ads:meta. |  |
| notes | string | Anything worth saying about the line. |  |
| planned | number | Money planned for this line. |  |
| spent | number | Money spent. For a line fed by ad spend, the sum of the booked days. |  |

