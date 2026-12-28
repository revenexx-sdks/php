# LoyaltyReferrals Service


```http request
GET https://api.revenexx.com/v1/loyalty/referral-codes
```

** Filter `?membership_id=`, `?contact_id=`, `?code=`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| membership_id | string | Keep only rows whose `membership_id` equals this. |  |
| contact_id | string | Keep only rows whose `contact_id` equals this. |  |
| code | string | Keep only rows whose `code` equals this. |  |
| uses | string | Keep only rows whose `uses` equals this. |  |
| active | string | Keep only rows whose `active` equals this. |  |


```http request
GET https://api.revenexx.com/v1/loyalty/referral-codes/{id}
```

** Returns one referral code with its member, how often it was claimed and whether it is active. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
POST https://api.revenexx.com/v1/loyalty/referral-codes/{id}/deactivate
```

** Switches a referral code off, so a new claim of it answers 404 `unknown_code`. Referrals already claimed carry on. The next request for the code of that membership makes a new one. A code that is already off is returned unchanged. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/loyalty/referrals
```

** Filter `?state=`, `?referrer_contact_id=`, `?referee_contact_id=`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| referral_code_id | string | Keep only rows whose `referral_code_id` equals this. |  |
| referrer_membership_id | string | Keep only rows whose `referrer_membership_id` equals this. |  |
| referrer_contact_id | string | Keep only rows whose `referrer_contact_id` equals this. |  |
| referee_contact_id | string | Keep only rows whose `referee_contact_id` equals this. |  |
| state | string | Keep only rows whose `state` equals this. |  |
| order_id | string | Keep only rows whose `order_id` equals this. |  |
| reason | string | Keep only rows whose `reason` equals this. |  |
| referee_voucher_code | string | Keep only rows whose `referee_voucher_code` equals this. |  |
| referrer_voucher_code | string | Keep only rows whose `referrer_voucher_code` equals this. |  |


```http request
POST https://api.revenexx.com/v1/loyalty/referrals/claim
```

** The storefront calls it at sign-up. Records the referral and, when the tenant set one, issues a welcome voucher. Claiming the same code again answers the first claim. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| code | string |  |  |
| contact_id | string |  |  |


```http request
GET https://api.revenexx.com/v1/loyalty/referrals/{id}
```

** Returns one referral: who referred whom, its state, the qualifying order and the voucher codes. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
POST https://api.revenexx.com/v1/loyalty/referrals/{id}/reject
```

** Rejects a referral that is `pending` or `qualified` and keeps the reason. Any other state is refused with 409 `referral_closed`, and a missing reason with 400. The referred person cannot claim another code afterwards. Vouchers already issued are not withdrawn. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| reason | string |  |  |


```http request
POST https://api.revenexx.com/v1/loyalty/referrals/{id}/reward
```

** For a referral that qualified while promotions could not issue the voucher. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| data | object | Request body |  |

