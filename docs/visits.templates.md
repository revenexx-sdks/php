# VisitsTemplates Service


```http request
POST https://api.revenexx.com/v1/visits/defaults
```

** Idempotent: creates what is missing and keeps what the tenant changed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
GET https://api.revenexx.com/v1/visits/report-templates
```

** The tenant's report templates; seeded with one default on first read. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| active | boolean | Only active (true) or inactive (false). |  |
| code | string | Only this code. |  |


```http request
POST https://api.revenexx.com/v1/visits/report-templates
```

** Cockpit users only. Fields are checked by name. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Offered for new reports. |  |
| code | string | A short code, fixed once created. |  |
| fields | array | The form. |  |
| is_default | boolean | Make it the default. |  |
| labels | object | Names per language. |  |
| name | string | The name. |  |
| position | integer | Order. |  |


```http request
DELETE https://api.revenexx.com/v1/visits/report-templates/{id}
```

** Refused with 409 template_in_use once a report was filled with it; switch it inactive instead. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The template. |  |


```http request
GET https://api.revenexx.com/v1/visits/report-templates/{id}
```

** One template. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The template. |  |


```http request
PUT https://api.revenexx.com/v1/visits/report-templates/{id}
```

** Cockpit users only. Changing the fields raises the template version; reports keep the version they were filled with. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The template. |  |
| active | boolean | Offered for new reports. |  |
| code | string | A short code, fixed once created. |  |
| fields | array | The form. |  |
| is_default | boolean | Make it the default. |  |
| labels | object | Names per language. |  |
| name | string | The name. |  |
| position | integer | Order. |  |


```http request
GET https://api.revenexx.com/v1/visits/vocabularies
```

** purpose and outcome. **


```http request
GET https://api.revenexx.com/v1/visits/vocabularies/{name}
```

** The words of purpose or outcome, for pickers. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** purpose or outcome. |  |


```http request
GET https://api.revenexx.com/v1/visits/vocabulary-values
```

** The editable rows behind purpose and outcome. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| vocabulary | string | Only this list. |  |


```http request
POST https://api.revenexx.com/v1/visits/vocabulary-values
```

** Cockpit users only. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Offered for new visits. |  |
| code | string | The code, fixed once created. |  |
| labels | object | Labels per language. |  |
| position | integer | Order. |  |
| vocabulary | string | The list. |  |


```http request
DELETE https://api.revenexx.com/v1/visits/vocabulary-values/{id}
```

** Refused with 409 value_in_use once a visit uses it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The word. |  |


```http request
GET https://api.revenexx.com/v1/visits/vocabulary-values/{id}
```

** One word. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The word. |  |


```http request
PUT https://api.revenexx.com/v1/visits/vocabulary-values/{id}
```

** Labels, order and active; the code is fixed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The word. |  |
| active | boolean | Offered for new visits. |  |
| code | string | The code, fixed once created. |  |
| labels | object | Labels per language. |  |
| position | integer | Order. |  |
| vocabulary | string | The list. |  |

