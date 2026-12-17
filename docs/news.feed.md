# NewsFeed Service


```http request
GET https://api.revenexx.com/v1/news/my/feed
```

** The entries and announcements that address the signed-in person, pinned and unread important ones first, then newest first. `archived=true` lists the archive instead. `locale` picks a translation of an announcement where one exists. An announcement is listed while it is published and inside its validity; one whose category the person muted in the inbox is left out unless it requires acknowledgement. A buyer's inbox answers 404 `inbox_off` when the merchant switched the shop's inbox off. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| archived | boolean | List the archived entries instead. |  |
| locale | string | The language to show announcements in, where translated. |  |


```http request
POST https://api.revenexx.com/v1/news/my/feed/read-all
```

** Marks every unread entry and announcement of the caller's inbox opened, for the caller only. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
GET https://api.revenexx.com/v1/news/my/feed/{id}
```

** One entry, if it addresses the caller; 404 otherwise, whether it exists or not. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The entry's or the announcement's id. |  |
| locale | string | The language to show it in, where translated. |  |


```http request
POST https://api.revenexx.com/v1/news/my/feed/{id}/acknowledge
```

** Records that the caller acknowledged the announcement (and opened it). An entry caused by an event is not acknowledged: 409 `not_acknowledgeable`. Marks are the caller's own; nobody else's state changes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The entry's or the announcement's id. |  |


```http request
POST https://api.revenexx.com/v1/news/my/feed/{id}/archive
```

** Moves the entry to the caller's archive. The author's receipts never show it. Marks are the caller's own; nobody else's state changes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The entry's or the announcement's id. |  |


```http request
POST https://api.revenexx.com/v1/news/my/feed/{id}/read
```

** Marks the entry opened for the caller. The first time is kept. Marks are the caller's own; nobody else's state changes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The entry's or the announcement's id. |  |


```http request
POST https://api.revenexx.com/v1/news/my/feed/{id}/unarchive
```

** Brings the entry back to the caller's inbox. Marks are the caller's own; nobody else's state changes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The entry's or the announcement's id. |  |


```http request
POST https://api.revenexx.com/v1/news/my/feed/{id}/unread
```

** Takes the caller's opened mark back. Marks are the caller's own; nobody else's state changes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The entry's or the announcement's id. |  |


```http request
GET https://api.revenexx.com/v1/news/my/unread-count
```

** How many entries of the inbox are unread, and how many announcements still wait for the person's acknowledgement. **

