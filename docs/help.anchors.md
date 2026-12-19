# HelpAnchors Service


```http request
GET https://api.revenexx.com/v1/help/anchors
```

** The merchant's anchors in every state. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| surface | string | Only this surface. |  |
| state | string | Only this state. |  |
| name | string | Only this name. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset (default 0). |  |
| order | string | Sort as 'column.asc' or 'column.desc'. |  |


```http request
POST https://api.revenexx.com/v1/help/anchors
```

** Added at the end unless a position is given. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string |  |  |
| surface | string | Where it is shown. Chosen once. |  |


```http request
GET https://api.revenexx.com/v1/help/anchors/expected
```

** One line per step, with the page it is on. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| surface | string | Where the help is shown. Default `shop`. |  |


```http request
POST https://api.revenexx.com/v1/help/anchors/report
```

** Marks anchors and the steps that point at them as found or missing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| found | array |  |  |
| missing | array |  |  |
| surface | string |  |  |


```http request
DELETE https://api.revenexx.com/v1/help/anchors/{id}
```

** Deleted for good, with what belongs to it. Standard content does not come back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The anchor's id. |  |


```http request
GET https://api.revenexx.com/v1/help/anchors/{id}
```

** One anchor as the merchant wrote it, in every language. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The anchor's id. |  |


```http request
PUT https://api.revenexx.com/v1/help/anchors/{id}
```

** Only what the body names changes; a text is replaced with all its languages. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The anchor's id. |  |
| name | string |  |  |
| surface | string | Where it is shown. Chosen once. |  |

