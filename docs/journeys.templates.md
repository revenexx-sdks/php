# JourneysTemplates Service


```http request
GET https://api.revenexx.com/v1/journeys/templates
```

** List the shipped flows **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| code | string | Keep only rows whose `code` equals this. |  |
| tier | string | Keep only rows whose `tier` equals this. |  |
| availability | string | Keep only rows whose `availability` equals this. |  |
| trigger_kind | string | Keep only rows whose `trigger_kind` equals this. |  |
| position | string | Keep only rows whose `position` equals this. |  |
| active | string | Keep only rows whose `active` equals this. |  |


```http request
POST https://api.revenexx.com/v1/journeys/templates/defaults
```

** Deprecated since 0.4.1: use `POST /journeys/templates/ensure` (`journeys.templates.ensure`). This alias runs the same handler and gives the same answer. Idempotent: writes every shipped template that has no row and corrects one whose flow changed. A template another request wrote in the meantime is answered as existing. Always runs on real time, never backdated. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/journeys/templates/ensure
```

** Idempotent: writes every shipped template that has no row and corrects one whose flow changed. Installing the app does the same; this is the write for a tenant installed without them. Reading the template list never writes. A template another request wrote in the meantime is answered as existing. Always runs on real time, never backdated. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/journeys/templates/{code}/copy
```

** Creates a draft journey from a shipped flow, with its trigger, goal and steps as version 1. The journey is named after `name`, or else after the German name of the flow. Nothing is published and nobody is enrolled. An unknown code answers 404, and a `campaign_ref` that is not an id is refused with 400. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| code | string | **Required** e.g. cart_recovery |  |
| campaign_ref | string | The campaign the copy belongs to, when a campaign creates it. |  |
| name | string | Defaults to the template name. |  |


```http request
GET https://api.revenexx.com/v1/journeys/templates/{id}
```

** Returns one shipped flow with its names and descriptions, its trigger, goal and steps, and its `availability`. To copy it, pass its `code`, not this id, to the copy operation. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |

