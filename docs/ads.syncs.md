# AdsSyncs Service


```http request
GET https://api.revenexx.com/v1/ads/audience-syncs
```

** Filter `?ad_account_id=`, `?audience_id=`, `?state=failed`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| ad_account_id | string | Keep only rows whose `ad_account_id` equals this. |  |
| audience_id | string | Keep only rows whose `audience_id` equals this. |  |
| audience_code | string | Keep only rows whose `audience_code` equals this. |  |
| subscription_type | string | Keep only rows whose `subscription_type` equals this. |  |
| external_audience_id | string | Keep only rows whose `external_audience_id` equals this. |  |
| state | string | Keep only rows whose `state` equals this. |  |
| active | string | Keep only rows whose `active` equals this. |  |
| stale | string | Keep only rows whose `stale` equals this. |  |
| member_count | string | Keep only rows whose `member_count` equals this. |  |
| matched_count | string | Keep only rows whose `matched_count` equals this. |  |
| uploaded_count | string | Keep only rows whose `uploaded_count` equals this. |  |
| skipped_count | string | Keep only rows whose `skipped_count` equals this. |  |
| last_error | string | Keep only rows whose `last_error` equals this. |  |


```http request
POST https://api.revenexx.com/v1/ads/audience-syncs
```

** Links an audience to an ad account. `ad_account_id`, `audience_id` and `subscription_type` are required, and a missing subscription type is refused with 400 `subscription_type_required`. Nothing is uploaded by this call. An audience already synced to the account is refused with 409 `sync_exists`, and an account in the trash with 409 `in_trash`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Switched on. A switched-off row stays for its history and does nothing. |  |
| ad_account_id | string | The ad account this row belongs to. |  |
| audience_code | string | Its code, copied for display. |  |
| audience_id | string | The audience in the audiences app. |  |
| external_audience_id | string | The custom audience id on the platform, once the workflow created it. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| subscription_type | string | The marketing-consents subscription type whose confirmed consent covers uploading a member. |  |


```http request
DELETE https://api.revenexx.com/v1/ads/audience-syncs/{id}
```

** Removes the sync for good, so no further uploads are requested for it. The call sends nothing to the ad platform, so an audience already there stays. To pause a sync, set `active: false` instead. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/ads/audience-syncs/{id}
```

** Returns one audience sync with its state, the counts reported for the last upload and the last error. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/ads/audience-syncs/{id}
```

** Changes `active`, `subscription_type`, `audience_code`, `external_audience_id` or `metadata`; other fields are ignored. Another account or audience is refused with 400 `sync_fixed`, and an empty subscription type with 400 `subscription_type_required`. A sync of an account in the trash is refused with 409 `in_trash`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| active | boolean | Switched on. A switched-off row stays for its history and does nothing. |  |
| ad_account_id | string | The ad account this row belongs to. |  |
| audience_code | string | Its code, copied for display. |  |
| audience_id | string | The audience in the audiences app. |  |
| external_audience_id | string | The custom audience id on the platform, once the workflow created it. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| subscription_type | string | The marketing-consents subscription type whose confirmed consent covers uploading a member. |  |


```http request
GET https://api.revenexx.com/v1/ads/audience-syncs/{id}/members
```

** SHA-256 of the trimmed, lower-cased e-mail of every member holding a confirmed subscription of the sync type — by default only consent, not the existing-customer exemption. Members without it are counted as skipped and never served. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| cursor | string | The next_cursor of the previous page. |  |
| limit | integer | Page size (default and max 500). |  |


```http request
POST https://api.revenexx.com/v1/ads/audience-syncs/{id}/request
```

** An account used with the own login is uploaded by the next run, within ten minutes, and `announced` is false. For any other, `audience_sync.requested` is announced for the workflow. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/ads/audience-syncs/{id}/result
```

** Records the outcome of an upload, as reported by the connector workflow. With `ok: false` or an `error` the sync becomes `failed`; otherwise it becomes `synced` and `last_synced_at` is set. The ad account takes over the error, or on success its last error is cleared and an `error` status returns to `connected`. A sync of an account in the trash is refused with 409 `account_in_trash`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| error | string |  |  |
| external_audience_id | string |  |  |
| matched_count | integer |  |  |
| member_count | integer |  |  |
| ok | boolean |  |  |
| skipped_count | integer |  |  |
| uploaded_count | integer |  |  |

