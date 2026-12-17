# PipelinePipelines Service


```http request
POST https://api.revenexx.com/v1/pipeline/defaults
```

** Seeds once what an installation seeds: one default pipeline (qualified 20, needs clarified 40, quote sent 60 reached by "quote sent", negotiation 80, won, lost) and the loss reasons. A second call adds nothing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
GET https://api.revenexx.com/v1/pipeline/pipelines
```

** The pipelines with their stages and the open opportunities in the caller's reach. A sales user gets the active pipelines with their active stages; a Cockpit user all, or `active=true|false`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Cockpit users: only active or only switched-off pipelines. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/pipelines
```

** Creates a pipeline with its open stages; it gets one won and one lost stage after them. The first pipeline of a tenant is the default. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| code | string | A code; made from the name when absent. |  |
| default_currency | string | ISO 4217 code for new opportunities (default EUR). |  |
| description | string | A description. |  |
| is_default | boolean | Make it the default pipeline. |  |
| labels | object | Names per language. |  |
| name | string | The name. |  |
| position | integer | Order. |  |
| stages | array | Its open stages, in order. |  |
| stale_after_days | integer | Stuck after these days (default 30). |  |
| value_basis | string | Which quote figure is the value. |  |
| won_rule | string | When the app wins by itself. |  |


```http request
DELETE https://api.revenexx.com/v1/pipeline/pipelines/{id}
```

** Deletes a pipeline that never held an opportunity, in the trash or not. Otherwise it is switched off. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The pipeline. |  |


```http request
GET https://api.revenexx.com/v1/pipeline/pipelines/{id}
```

** One pipeline with its stages, open ones in order, then won, then lost. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The pipeline. |  |


```http request
PUT https://api.revenexx.com/v1/pipeline/pipelines/{id}
```

** Changes the name, default currency, won rule, value basis, stuck days, order, default flag or active flag. A pipeline that holds opportunities is switched off, never deleted; the default pipeline cannot be switched off. A changed value basis re-applies to its open opportunities. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The pipeline. |  |
| active | boolean | Switch it on or off. |  |
| default_currency | string | ISO 4217 code for new opportunities (default EUR). |  |
| description | string | A description. |  |
| is_default | boolean | Make it the default pipeline. |  |
| labels | object | Names per language. |  |
| name | string | The name. |  |
| position | integer | Order. |  |
| stale_after_days | integer | Stuck after these days (default 30). |  |
| value_basis | string | Which quote figure is the value. |  |
| won_rule | string | When the app wins by itself. |  |


```http request
GET https://api.revenexx.com/v1/pipeline/pipelines/{id}/board
```

** The open stages as columns in order and the won and lost stage apart as closed columns, each with its count, its sums per currency (never across currencies) and its first cards by close date. `stage_id` and `offset` read further cards of one column. With `flat=true` the cards come as one list `cards` and the column figures as `totals`, as the Cockpit's board view reads them. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The pipeline. |  |
| closed | boolean | Include the won and lost columns (default true). |  |
| owner | string | Only this owner. |  |
| close_from | string | Expected close on or after. |  |
| close_to | string | Expected close on or before. |  |
| stage_id | string | Only this column. |  |
| limit | integer | Cards per column (default 50). |  |
| offset | integer | Cards skipped per column. |  |
| flat | boolean | Cards as one list, figures as totals. |  |

