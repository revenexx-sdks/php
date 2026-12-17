# PipelineVocabularyValues Service


```http request
GET https://api.revenexx.com/v1/pipeline/vocabulary-values
```

** The values, switched-off ones too for Cockpit users. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| vocabulary | string | Only this list. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/vocabulary-values
```

** Adds a value to a list. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| code | string | Lower case code. |  |
| labels | object | Names per language; en required. |  |
| position | integer | Order. |  |
| vocabulary | string | The list. |  |


```http request
DELETE https://api.revenexx.com/v1/pipeline/vocabulary-values/{id}
```

** Deletes a value no opportunity names; otherwise switch it off. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The value. |  |


```http request
PUT https://api.revenexx.com/v1/pipeline/vocabulary-values/{id}
```

** Changes the names, the order or the active flag. A switched-off value is no longer offered. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The value. |  |
| active | boolean | Offered or not. |  |
| labels | object | Names per language. |  |
| position | integer | Order. |  |

