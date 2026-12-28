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
| host | string | **Required** The link domain to change, as its hostname or its id. A host that is not one of your link domains is refused with 404 `host_not_found`. |  |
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
| host | string | Only links on this link domain, given as its hostname, for example go.example.com. Case does not matter. |  |
| kind | string | Only links of this kind: `short`, `fixed`, `redirect_rule`, `product` or `app`. Any other value is ignored. |  |
| q | string | Text to search for in the path, the title and the target URLs. Case does not matter. |  |
| page | string | Page of the list, starting at 1. A page holds 50 links. |  |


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
| link | string | **Required** The id of the link. An unknown id is refused with 404 `link_not_found`. |  |


```http request
GET https://api.revenexx.com/v1/links/links/{link}
```

** One link. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required** The id of the link. An unknown id is refused with 404 `link_not_found`. |  |


```http request
PATCH https://api.revenexx.com/v1/links/links/{link}
```

** Change a link. Administrator role. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required** The id of the link. An unknown id is refused with 404 `link_not_found`. |  |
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
| link | string | **Required** The id of the link. An unknown id is refused with 404 `link_not_found`. |  |
| format | string | `png` gives a PNG image. Any other value, or none, gives SVG. |  |
| design | string | The id of the QR design to draw with. Without it the default design is used, or plain black on white when there is none. An unknown id is refused with 404 `design_not_found`. |  |
| size | string | Width of the PNG in pixels, from 128 to 4096, 1024 by default. A value outside the range is moved to the nearest bound. Each module is drawn in whole pixels, so the image can differ a little from this size. SVG ignores it. |  |


```http request
GET https://api.revenexx.com/v1/links/links/{link}/qr/check
```

** Whether the QR code will scan, and its minimum print width. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required** The id of the link. An unknown id is refused with 404 `link_not_found`. |  |
| design | string | The id of the QR design to check. Without it the default design is used, or plain black on white when there is none. An unknown id is refused with 404 `design_not_found`. |  |
| distance_cm | string | The distance in centimetres the code is scanned from, 30 by default. A value outside 5 to 500 is moved to the nearest bound. The minimum print width in the answer follows from it. |  |


```http request
GET https://api.revenexx.com/v1/links/links/{link}/stats
```

** The clicks of a link, per day, by source, country, device and referrer, from beats. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| link | string | **Required** The id of the link. An unknown id is refused with 404 `link_not_found`. |  |
| from | string | First day of the period, as YYYY-MM-DD. Without it the period covers the seven days up to its end. A value in another form is ignored. |  |
| to | string | Last day of the period, as YYYY-MM-DD. That day is counted. Without it the period ends today. A value in another form is ignored. |  |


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
| color | string | **Required** The id of the palette colour. An unknown id is refused with 404 `colour_not_found`. |  |


```http request
PATCH https://api.revenexx.com/v1/links/qr/colors/{color}
```

** Change a palette colour. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| color | string | **Required** The id of the palette colour. An unknown id is refused with 404 `colour_not_found`. |  |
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
| design | string | **Required** The id of the QR design. An unknown id is refused with 404 `design_not_found`. |  |


```http request
PATCH https://api.revenexx.com/v1/links/qr/designs/{design}
```

** Change a QR design. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| design | string | **Required** The id of the QR design. An unknown id is refused with 404 `design_not_found`. |  |
| data | object | Request body |  |


```http request
DELETE https://api.revenexx.com/v1/links/qr/designs/{design}/logo
```

** Remove the design's logo. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| design | string | **Required** The id of the QR design. An unknown id is refused with 404 `design_not_found`. |  |


```http request
POST https://api.revenexx.com/v1/links/qr/designs/{design}/logo
```

** Upload the design's logo (PNG, JPEG, WebP or SVG, at most 512 KB). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| design | string | **Required** The id of the QR design. An unknown id is refused with 404 `design_not_found`. |  |
| logo | file |  |  |

