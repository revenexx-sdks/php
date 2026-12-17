# PipelineStages Service


```http request
POST https://api.revenexx.com/v1/pipeline/pipelines/{id}/stages
```

** Adds an open stage before the won and lost stage. A pipeline keeps exactly one won and one lost stage. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The pipeline. |  |
| labels | object | Names per language. |  |
| name | string | The name. |  |
| position | integer | Order among the open stages. |  |
| probability | integer | Percent; fixed at 100 for won and 0 for lost. |  |
| reached_by | string | The fact that moves an opportunity here; at most one stage per fact. |  |
| stale_after_days | integer | Overrides the pipeline's stuck days. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/pipelines/{id}/stages/order
```

** Takes every open stage of the pipeline once, in the new order. Won and lost stay after them. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The pipeline. |  |
| stage_ids | array | The open stages in their new order. |  |


```http request
DELETE https://api.revenexx.com/v1/pipeline/pipelines/{id}/stages/{stage_id}
```

** Deletes an open stage no opportunity and no history row names. Otherwise it is switched off. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The pipeline. |  |
| stage_id | string | **Required** The stage. |  |


```http request
PUT https://api.revenexx.com/v1/pipeline/pipelines/{id}/stages/{stage_id}
```

** Changes a stage's name, probability, fact, stuck days or active flag. A changed probability applies to the open opportunities in the stage; their history keeps the probability at entry. Won and lost keep their probability and cannot be switched off. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The pipeline. |  |
| stage_id | string | **Required** The stage. |  |
| active | boolean | Switch it on or off. |  |
| labels | object | Names per language. |  |
| name | string | The name. |  |
| probability | integer | Percent; fixed at 100 for won and 0 for lost. |  |
| reached_by | string | The fact that moves an opportunity here; at most one stage per fact. |  |
| stale_after_days | integer | Overrides the pipeline's stuck days. |  |

