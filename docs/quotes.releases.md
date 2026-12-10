# QuotesReleases Service


```http request
POST https://api.revenexx.com/v1/quotes/quotes/{id}/release-request
```

** A sales user whose quote on the desk (`requested`, `in_review`) has a position discounted above their own limit, within the central one, and who does not hold `revenexx.quotes.release`, asks for it to be released. The request is recorded with the quote's revision and a fingerprint of its prices and positions, the quote shows `release_status: requested`, and everyone who holds `revenexx.quotes.release` with a scope covering the quote's customer is told by push and in their inbox (occasion `quotes.release_requested`), the requester left out. The request stands whether or not anyone could be told; `notified` says how many were, `approvers` how many there are (null when they could not be asked). Asked again for the same positions, the open request is answered (200, `repeated: true`) and nobody is told twice; asked for changed positions, the earlier request lapses and a new one is made. Only a sales user asks; the back office sends within the central limit itself. A SALES USER needs `revenexx.quotes.price` (403 `permission_missing` without it) and reaches only the quotes of the organizations in the data scope the gateway states for that key; any other quote is a 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The quote. |  |
| note | string | What the requester tells whoever decides, e.g. why the discount is worth it. |  |


```http request
GET https://api.revenexx.com/v1/quotes/releases
```

** The release requests, newest first. `status=requested` is an approver's worklist. A buyer is refused (403 `caller_not_accepted`). A SALES USER needs `revenexx.quotes.read` (403 `permission_missing` without it) and reads only the releases of the organizations in the data scope the gateway states for that key. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| status | string | One state or several, separated by commas: requested, released, declined, lapsed, used. |  |
| quote_id | string | The releases of one quote. |  |
| organization_id | string | The releases of one customer. |  |
| requested_by | string | The releases one person asked for. |  |
| decided_by | string | The releases one person decided. |  |
| limit | integer | Page size (default 50, max 200). A larger value is clamped rather than refused. |  |
| offset | integer | Row offset for pagination (default 0). Page with `page.total` and `page.hasMore`. |  |


```http request
GET https://api.revenexx.com/v1/quotes/releases/{id}
```

** One release request, as it stands. A buyer is refused (403 `caller_not_accepted`). A SALES USER needs `revenexx.quotes.read` (403 `permission_missing` without it) and reads only the releases of the organizations in the data scope the gateway states for that key. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The release. |  |


```http request
POST https://api.revenexx.com/v1/quotes/releases/{id}/decline
```

** Someone who may release discounts declines a request, with a reason the requester reads. The quote shows `release_status: declined` and stays on the desk; the sales user prices it within their limit, or asks again. They are told (occasion `quotes.release_declined`; the reason is in the inbox entry, not in the push). Nobody declines their own request. A SALES USER needs `revenexx.quotes.release` (403 `permission_missing` without it) and reaches only the releases of the organizations in the data scope the gateway states for that key; any other is a 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The release. |  |
| reason | string | Why the discount is not released, in the words the sales user reads. |  |


```http request
POST https://api.revenexx.com/v1/quotes/releases/{id}/release
```

** Someone who may release discounts releases a request: a sales user holding `revenexx.quotes.release` for the quote's customer, or the back office. The release holds for exactly the positions it was asked for: when a price or a position changed meanwhile, or the quote left the desk, it lapses instead (409 `release_lapsed`) and the sales user asks again. No release lifts the central limit (422). Nobody releases their own request. The quote shows `release_status: released`, the sales user may send it, and they are told (occasion `quotes.release_granted`); `requester_told` says whether the message was taken. A SALES USER needs `revenexx.quotes.release` (403 `permission_missing` without it) and reaches only the releases of the organizations in the data scope the gateway states for that key; any other is a 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The release. |  |
| data | object | Request body |  |

