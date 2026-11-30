# Links Service


```http request
GET https://api.revenexx.com/v1/links/hosts
```

** The tenant's link hosts. **


```http request
PATCH https://api.revenexx.com/v1/links/hosts/{host}
```

** Change a host's link settings. Administrator role. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| host | string | **Required**  |  |
| code_alphabet | string |  |  |
| code_case_sensitive | boolean |  |  |
| code_length | integer |  |  |
| root_redirect | string |  |  |
| unknown_path | string |  |  |


```http request
GET https://api.revenexx.com/v1/links/links
```

** The tenant's links, newest first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| host | string |  |  |
| kind | string |  |  |
| q | string |  |  |
| page | string |  |  |


```http request
POST https://api.revenexx.com/v1/links/links
```

** Create a link on one of the tenant's hosts. Administrator role. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| campaign_id | string |  |  |
| expires_at | string |  |  |
| host | string | Tenant surface only: one of the tenant's link hosts. |  |
| kind | string |  |  |
| match | string |  |  |
| pass_query | boolean |  |  |
| path | string | Leave out for a short link to get a code from the host's settings. |  |
| redirect_status | integer |  |  |
| status | string |  |  |
| tags | array |  |  |
| targets | array |  |  |
| title | string |  |  |


```http request
DELETE https://api.revenexx.com/v1/links/links/{link}
```

** Delete a link. Administrator role. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required**  |  |


```http request
GET https://api.revenexx.com/v1/links/links/{link}
```

** One link. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required**  |  |


```http request
PATCH https://api.revenexx.com/v1/links/links/{link}
```

** Change a link. Administrator role. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required**  |  |
| campaign_id | string |  |  |
| expires_at | string |  |  |
| host | string | Tenant surface only: one of the tenant's link hosts. |  |
| kind | string |  |  |
| match | string |  |  |
| pass_query | boolean |  |  |
| path | string | Leave out for a short link to get a code from the host's settings. |  |
| redirect_status | integer |  |  |
| status | string |  |  |
| tags | array |  |  |
| targets | array |  |  |
| title | string |  |  |


```http request
GET https://api.revenexx.com/v1/links/links/{link}/qr
```

** The link's QR code as SVG or PNG; it encodes the link, never the target. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required**  |  |
| format | string |  |  |
| design | string |  |  |
| size | string |  |  |


```http request
GET https://api.revenexx.com/v1/links/links/{link}/qr/check
```

** Whether the QR code will scan, and its minimum print width. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required**  |  |
| design | string |  |  |
| distance_cm | string |  |  |


```http request
GET https://api.revenexx.com/v1/links/links/{link}/stats
```

** The clicks of a link, per day, by source, country, device and referrer, from beats. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required**  |  |
| from | string |  |  |
| to | string |  |  |


```http request
GET https://api.revenexx.com/v1/links/me
```

** The signed-in merchant, in the tenant they named. **


```http request
GET https://api.revenexx.com/v1/links/qr/colors
```

** The QR palette. **


```http request
POST https://api.revenexx.com/v1/links/qr/colors
```

** Add a colour to the QR palette. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
DELETE https://api.revenexx.com/v1/links/qr/colors/{color}
```

** Remove a palette colour. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| color | string | **Required**  |  |


```http request
PATCH https://api.revenexx.com/v1/links/qr/colors/{color}
```

** Change a palette colour. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| color | string | **Required**  |  |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/links/qr/designs
```

** The QR designs. **


```http request
POST https://api.revenexx.com/v1/links/qr/designs
```

** Create a QR design. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
DELETE https://api.revenexx.com/v1/links/qr/designs/{design}
```

** Delete a QR design and its logo. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| design | string | **Required**  |  |


```http request
PATCH https://api.revenexx.com/v1/links/qr/designs/{design}
```

** Change a QR design. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| design | string | **Required**  |  |
| data | object | Request body |  |


```http request
DELETE https://api.revenexx.com/v1/links/qr/designs/{design}/logo
```

** Remove the design's logo. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| design | string | **Required**  |  |


```http request
POST https://api.revenexx.com/v1/links/qr/designs/{design}/logo
```

** Upload the design's logo (PNG, JPEG, WebP or SVG, at most 512 KB). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| design | string | **Required**  |  |
| logo | file |  |  |

