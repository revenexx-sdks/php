# PipelineForecast Service


```http request
GET https://api.revenexx.com/v1/pipeline/forecast
```

** Open opportunities by the month of their expected close date, a row overdue for passed dates and undated for none, and what was won per month; one row per currency, never converted. `owner=me` always answers; another owner needs the team right and the tenant's switch. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| pipeline_id | string | Only this pipeline. |  |
| from | string | From this month. |  |
| to | string | Up to this month. |  |
| owner | string | Only this owner. |  |


```http request
GET https://api.revenexx.com/v1/pipeline/forecast/by-owner
```

** The forecast rows per owner, for the opportunities in the scope of the team right, while the tenant's switch forecast_per_person is on. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| pipeline_id | string | Only this pipeline. |  |
| from | string | From this month. |  |
| to | string | Up to this month. |  |


```http request
GET https://api.revenexx.com/v1/pipeline/summary
```

** Count, open and weighted value of the open opportunities in reach, one total per currency, and per stage and currency for one pipeline. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| pipeline_id | string | Only this pipeline; also answers per stage. |  |

