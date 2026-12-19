# HelpArticles Service


```http request
GET https://api.revenexx.com/v1/help/articles
```

** The merchant's articles in every state. **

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
POST https://api.revenexx.com/v1/help/articles
```

** Created as a draft. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| audience | string | Everyone, or signed-in people only. |  |
| body | object | One text per language. |  |
| key | string | Names the record in links and progress. Chosen once. |  |
| keywords | array | Further words the search finds it by. |  |
| pages | array | The pages it belongs to: shown first there. |  |
| position | integer | The order, ascending. |  |
| surface | string | Where it is shown. Chosen once. |  |
| title | object | One text per language. |  |
| tour_key | string | A tour that shows the same thing. |  |


```http request
DELETE https://api.revenexx.com/v1/help/articles/{id}
```

** Deleted for good, with what belongs to it. Standard content does not come back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The article's id. |  |


```http request
GET https://api.revenexx.com/v1/help/articles/{id}
```

** One article as the merchant wrote it, in every language. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The article's id. |  |


```http request
PUT https://api.revenexx.com/v1/help/articles/{id}
```

** Only what the body names changes; a text is replaced with all its languages. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The article's id. |  |
| audience | string | Everyone, or signed-in people only. |  |
| body | object | One text per language. |  |
| key | string | Names the record in links and progress. Chosen once. |  |
| keywords | array | Further words the search finds it by. |  |
| pages | array | The pages it belongs to: shown first there. |  |
| position | integer | The order, ascending. |  |
| surface | string | Where it is shown. Chosen once. |  |
| title | object | One text per language. |  |
| tour_key | string | A tour that shows the same thing. |  |


```http request
POST https://api.revenexx.com/v1/help/articles/{id}/archive
```

** No longer shown; the text stays. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The article's id. |  |


```http request
POST https://api.revenexx.com/v1/help/articles/{id}/publish
```

** Shown from now on. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The article's id. |  |

