# AdsPlatforms Service


```http request
GET https://api.revenexx.com/v1/ads/conversion-targets
```

** Conversion actions for uploaded clicks at Google Ads, pixels at Meta, nothing at LinkedIn. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| ad_account_id | string | **Required** The ad account. |  |


```http request
GET https://api.revenexx.com/v1/ads/platform-accounts
```

** Read from the platform on every call. `added` marks an account that is already here. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| platform | string | **Required** Which platform. |  |


```http request
POST https://api.revenexx.com/v1/ads/platform-accounts
```

** Name and currency are the platform's. From then on this app imports its spend, sends its conversions and uploads its audiences itself. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| external_account_id | string |  |  |
| platform | string |  |  |


```http request
GET https://api.revenexx.com/v1/ads/platforms
```

** One item per platform: `state` is `connected` or the reason it is not, and what this app does there. Asks Connect, never the platform. **

