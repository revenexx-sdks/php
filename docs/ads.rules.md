# AdsRules Service


```http request
GET https://api.revenexx.com/v1/ads/conversion-rules
```

** Filter `?ad_account_id=`, `?event=`, `?active=true`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| ad_account_id | string | Keep only rows whose `ad_account_id` equals this. |  |
| name | string | Keep only rows whose `name` equals this. |  |
| event | string | Keep only rows whose `event` equals this. |  |
| value_source | string | Keep only rows whose `value_source` equals this. |  |
| external_conversion_ref | string | Keep only rows whose `external_conversion_ref` equals this. |  |
| consent_purpose | string | Keep only rows whose `consent_purpose` equals this. |  |
| active | string | Keep only rows whose `active` equals this. |  |


```http request
POST https://api.revenexx.com/v1/ads/conversion-rules
```

** Adds a rule that reports one kind of event to one ad account. `ad_account_id`, `name` and `event` are required. `value_source` defaults to `order_net`, `consent_purpose` to the tenant setting, and the rule starts active. A `fixed` value needs a `fixed_value` above 0 (400), and an account in the trash is refused with 409 `in_trash`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Switched on. A switched-off row stays for its history and does nothing. |  |
| ad_account_id | string | The ad account this row belongs to. |  |
| consent_purpose | string | The consent manager purpose the visitor must have allowed. |  |
| event | string | `order.placed`, `subscription.confirmed` or `form.submitted`. |  |
| external_conversion_ref | string | The conversion on the platform: the conversion action id at Google Ads, the pixel id at Meta. Conversions of a rule without one wait. |  |
| fixed_value | number | The value when value_source is fixed. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| name | string | What the merchant calls the rule. |  |
| value_source | string | `order_net` (goods after discount, no tax or freight), `order_gross`, `fixed` or `none`. A sign-up or a form has no order, so it reports a value only when it is `fixed`. |  |


```http request
DELETE https://api.revenexx.com/v1/ads/conversion-rules/{id}
```

** Removes a rule for good. A rule that has recorded a conversion, sent or not, is refused with 409 `rule_in_use`; set `active: false` to switch it off instead. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/ads/conversion-rules/{id}
```

** Returns one conversion rule. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/ads/conversion-rules/{id}
```

** Changes the fields the body names; the resulting rule is checked like a new one. Another `ad_account_id` is refused with 400 `rule_fixed`, and an empty `consent_purpose` with 400. Conversions already recorded keep their value and state. A rule of an account in the trash is refused with 409 `in_trash`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| active | boolean | Switched on. A switched-off row stays for its history and does nothing. |  |
| ad_account_id | string | The ad account this row belongs to. |  |
| consent_purpose | string | The consent manager purpose the visitor must have allowed. |  |
| event | string | `order.placed`, `subscription.confirmed` or `form.submitted`. |  |
| external_conversion_ref | string | The conversion on the platform: the conversion action id at Google Ads, the pixel id at Meta. Conversions of a rule without one wait. |  |
| fixed_value | number | The value when value_source is fixed. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| name | string | What the merchant calls the rule. |  |
| value_source | string | `order_net` (goods after discount, no tax or freight), `order_gross`, `fixed` or `none`. A sign-up or a form has no order, so it reports a value only when it is `fixed`. |  |

