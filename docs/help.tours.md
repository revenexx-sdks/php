# HelpTours Service


```http request
GET https://api.revenexx.com/v1/help/steps
```

** The merchant's steps in every state. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| tour_id | string | Only this tour_id. |  |
| anchor | string | Only this anchor. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset (default 0). |  |
| order | string | Sort as 'column.asc' or 'column.desc'. |  |


```http request
POST https://api.revenexx.com/v1/help/steps
```

** Added at the end unless a position is given. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| advance | string | How the person goes on: a button, or by using the marked place. |  |
| anchor | string | The `data-tour` mark it points at. |  |
| body | object | One text per language. |  |
| path | string | A page of the surface. |  |
| placement | string |  |  |
| position | integer | The order, ascending. |  |
| title | object | One text per language. |  |
| tour_id | string |  |  |


```http request
DELETE https://api.revenexx.com/v1/help/steps/{id}
```

** Deleted for good, with what belongs to it. Standard content does not come back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The step's id. |  |


```http request
GET https://api.revenexx.com/v1/help/steps/{id}
```

** One step as the merchant wrote it, in every language. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The step's id. |  |


```http request
PUT https://api.revenexx.com/v1/help/steps/{id}
```

** Only what the body names changes; a text is replaced with all its languages. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The step's id. |  |
| advance | string | How the person goes on: a button, or by using the marked place. |  |
| anchor | string | The `data-tour` mark it points at. |  |
| body | object | One text per language. |  |
| path | string | A page of the surface. |  |
| placement | string |  |  |
| position | integer | The order, ascending. |  |
| title | object | One text per language. |  |
| tour_id | string |  |  |


```http request
GET https://api.revenexx.com/v1/help/tours
```

** The merchant's tours in every state. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| surface | string | Only this surface. |  |
| status | string | Only this status. |  |
| audience | string | Only this audience. |  |
| key | string | Only this key. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset (default 0). |  |
| order | string | Sort as 'column.asc' or 'column.desc'. |  |


```http request
POST https://api.revenexx.com/v1/help/tours
```

** Created as a draft. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| audience | string | Everyone, or signed-in people only. |  |
| duration_seconds | integer |  |  |
| key | string | Names the record in links and progress. Chosen once. |  |
| pages | array | The pages it belongs to: shown first there. |  |
| position | integer | The order, ascending. |  |
| start_path | string | The page it starts on, without a language prefix. |  |
| summary | object | One text per language. |  |
| surface | string | Where it is shown. Chosen once. |  |
| title | object | One text per language. |  |


```http request
DELETE https://api.revenexx.com/v1/help/tours/{id}
```

** Deleted for good, with what belongs to it. Standard content does not come back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The tour's id. |  |


```http request
GET https://api.revenexx.com/v1/help/tours/{id}
```

** One tour as the merchant wrote it, in every language. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The tour's id. |  |


```http request
PUT https://api.revenexx.com/v1/help/tours/{id}
```

** Only what the body names changes; a text is replaced with all its languages. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The tour's id. |  |
| audience | string | Everyone, or signed-in people only. |  |
| duration_seconds | integer |  |  |
| key | string | Names the record in links and progress. Chosen once. |  |
| pages | array | The pages it belongs to: shown first there. |  |
| position | integer | The order, ascending. |  |
| start_path | string | The page it starts on, without a language prefix. |  |
| summary | object | One text per language. |  |
| surface | string | Where it is shown. Chosen once. |  |
| title | object | One text per language. |  |


```http request
POST https://api.revenexx.com/v1/help/tours/{id}/archive
```

** No longer offered; links to it start nothing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The tour's id. |  |


```http request
GET https://api.revenexx.com/v1/help/tours/{id}/figures
```

** How many people started, completed and left it, and at which step. Counted from the progress still kept; never names a person. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The tour's id. |  |
| lang | string | The language, e.g. `de` or `de-DE`. A missing text answers in English, then German. |  |


```http request
POST https://api.revenexx.com/v1/help/tours/{id}/preview
```

** Answers an address of the shop or the Sales Portal that shows the tour as it stands, for 24 hours. A preview stores no progress. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The tour's id. |  |


```http request
POST https://api.revenexx.com/v1/help/tours/{id}/publish
```

** Goes live only when its check passes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The tour's id. |  |


```http request
GET https://api.revenexx.com/v1/help/tours/{id}/readiness
```

** A start page, at least one step, a text in every step and no anchor known to be missing. Missing translations and unchecked anchors are warnings. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The tour's id. |  |
| lang | string | The language, e.g. `de` or `de-DE`. A missing text answers in English, then German. |  |

