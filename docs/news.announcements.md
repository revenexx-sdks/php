# NewsAnnouncements Service


```http request
GET https://api.revenexx.com/v1/news/announcements
```

** A Cockpit user lists every announcement and message; a sales user their own, and those waiting for a release they may give. Filter by `state`, `kind`, `purpose`; a Cockpit user also by `author`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| state | string | Only this state. |  |
| kind | string | Only announcements or only messages. |  |
| purpose | string | Only service texts or only marketing. |  |
| author | string | Cockpit users: only this author reference. |  |


```http request
POST https://api.revenexx.com/v1/news/announcements
```

** A draft nobody else sees. A sales user names their own customers only and needs revenexx.news.announcements.manage; push or e-mail needs revenexx.news.announcements.notify; marketing is for Cockpit users. The author is recorded as `rep:<code>` or `operator:<subject>`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| attachments | array |  |  |
| audience | array | Whom it addresses. |  |
| body | string | The text. |  |
| image_url | string | A picture, as an https address. |  |
| locale | string | The language it is written in. |  |
| notify_email | boolean | E-mail on publication. Off by default; marketing e-mail is handed to the mailings app. |  |
| notify_push | boolean | Push on publication. Off by default; a sales user needs revenexx.news.announcements.notify. |  |
| pinned_until | string |  |  |
| priority | string |  |  |
| product_ids | array | Up to six products, in order. |  |
| publish_at | string | Publish at this time instead of at once. |  |
| purpose | string | Marketing is published by Cockpit users only. Default service. |  |
| requires_ack | boolean | Ask the reader to acknowledge it. Such an announcement shows in the inbox even when its category is muted. |  |
| title | string | The headline. |  |
| translations | object | Title and text per further language. |  |
| valid_from | string |  |  |
| valid_until | string |  |  |


```http request
GET https://api.revenexx.com/v1/news/announcements/{id}
```

** With its audience as written and its targets as fixed at publication. A sales user reads their own, and those waiting for their release. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The announcement's id. |  |


```http request
PUT https://api.revenexx.com/v1/news/announcements/{id}
```

** Only what the body names changes. A published announcement keeps its audience, purpose and notifications and changes its words and display only; the log keeps the earlier text. A change to one that waits for a release or is scheduled takes it back to a draft. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The announcement's id. |  |
| attachments | array |  |  |
| audience | array | Whom it addresses. |  |
| body | string | The text. |  |
| image_url | string | A picture, as an https address. |  |
| locale | string | The language it is written in. |  |
| notify_email | boolean | E-mail on publication. Off by default; marketing e-mail is handed to the mailings app. |  |
| notify_push | boolean | Push on publication. Off by default; a sales user needs revenexx.news.announcements.notify. |  |
| pinned_until | string |  |  |
| priority | string |  |  |
| product_ids | array | Up to six products, in order. |  |
| publish_at | string | Publish at this time instead of at once. |  |
| purpose | string | Marketing is published by Cockpit users only. Default service. |  |
| requires_ack | boolean | Ask the reader to acknowledge it. Such an announcement shows in the inbox even when its category is muted. |  |
| title | string | The headline. |  |
| translations | object | Title and text per further language. |  |
| valid_from | string |  |  |
| valid_until | string |  |  |


```http request
GET https://api.revenexx.com/v1/news/announcements/{id}/log
```

** Every creation, change, submission, scheduling, publication, release and withdrawal, with the person, the time and the text as it was. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The announcement's id. |  |


```http request
POST https://api.revenexx.com/v1/news/announcements/{id}/publish
```

** Fixes the audience (a sales user's "my customers" as the list of their customers now) and publishes at once, or at `publish_at`. A sales user's text reaching more than one customer waits for a release instead. Push and e-mail, when ticked, are handed to the messaging service in batches. A sales user publishes at most the daily limit (429 `daily_limit_reached`). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The announcement's id. |  |
| publish_at | string |  |  |


```http request
GET https://api.revenexx.com/v1/news/announcements/{id}/receipts
```

** For its author and Cockpit users only; anybody else gets 404. With named receipts on at publication: who opened and who acknowledged, by name and time. Off: counts only. Whether a reader archived it is never said. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The announcement's id. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |


```http request
POST https://api.revenexx.com/v1/news/announcements/{id}/release
```

** Publishes a sales user's text that reaches more than one customer. A Cockpit user releases any; a sales user needs revenexx.news.announcements.release with a scope that holds every customer it reaches. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The announcement's id. |  |


```http request
POST https://api.revenexx.com/v1/news/announcements/{id}/withdraw
```

** Takes it out of every inbox and every count at once, and stops a handover still running. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The announcement's id. |  |

