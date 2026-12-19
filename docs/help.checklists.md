# HelpChecklists Service


```http request
GET https://api.revenexx.com/v1/help/checklist-items
```

** The merchant's items in every state. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| checklist_id | string | Only this checklist_id. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset (default 0). |  |
| order | string | Sort as 'column.asc' or 'column.desc'. |  |


```http request
POST https://api.revenexx.com/v1/help/checklist-items
```

** Added at the end unless a position is given. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| checklist_id | string |  |  |
| done_when | string | What completes the item. |  |
| path | string | A page of the surface. |  |
| position | integer | The order, ascending. |  |
| title | object | One text per language. |  |
| tour_id | string |  |  |


```http request
DELETE https://api.revenexx.com/v1/help/checklist-items/{id}
```

** Deleted for good, with what belongs to it. Standard content does not come back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The item's id. |  |


```http request
GET https://api.revenexx.com/v1/help/checklist-items/{id}
```

** One item as the merchant wrote it, in every language. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The item's id. |  |


```http request
PUT https://api.revenexx.com/v1/help/checklist-items/{id}
```

** Only what the body names changes; a text is replaced with all its languages. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The item's id. |  |
| checklist_id | string |  |  |
| done_when | string | What completes the item. |  |
| path | string | A page of the surface. |  |
| position | integer | The order, ascending. |  |
| title | object | One text per language. |  |
| tour_id | string |  |  |


```http request
GET https://api.revenexx.com/v1/help/checklists
```

** The merchant's checklists in every state. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| surface | string | Only this surface. |  |
| status | string | Only this status. |  |
| key | string | Only this key. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset (default 0). |  |
| order | string | Sort as 'column.asc' or 'column.desc'. |  |


```http request
POST https://api.revenexx.com/v1/help/checklists
```

** Created as a draft. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | Names the record in links and progress. Chosen once. |  |
| surface | string | Where it is shown. Chosen once. |  |
| title | object | One text per language. |  |


```http request
DELETE https://api.revenexx.com/v1/help/checklists/{id}
```

** Deleted for good, with what belongs to it. Standard content does not come back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The checklist's id. |  |


```http request
GET https://api.revenexx.com/v1/help/checklists/{id}
```

** One checklist as the merchant wrote it, in every language. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The checklist's id. |  |


```http request
PUT https://api.revenexx.com/v1/help/checklists/{id}
```

** Only what the body names changes; a text is replaced with all its languages. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The checklist's id. |  |
| key | string | Names the record in links and progress. Chosen once. |  |
| surface | string | Where it is shown. Chosen once. |  |
| title | object | One text per language. |  |


```http request
POST https://api.revenexx.com/v1/help/checklists/{id}/archive
```

** No longer shown. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The checklist's id. |  |


```http request
POST https://api.revenexx.com/v1/help/checklists/{id}/publish
```

** It takes over from the one that was live on the same surface. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The checklist's id. |  |

