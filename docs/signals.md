# Signals Service


```http request
POST https://api.revenexx.com/v1/signals/cleanup
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/signals/hints
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| unassigned | boolean | Only the hints of customers nobody carries. |  |
| limit | integer | Page size (default 100). |  |
| offset | integer | Row offset. |  |


```http request
POST https://api.revenexx.com/v1/signals/hints/{id}/take
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a hint. |  |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/signals/my/briefing
```

** Off until the tenant switches the setting briefing_enabled on. Without the switch or a model the text is null and the list stands alone; status says why. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| locale | string | The language of the text, e.g. de or en (default de). |  |


```http request
GET https://api.revenexx.com/v1/signals/my/hints
```

** Answers a signed-in sales user, or a Cockpit user the gateway names; anyone else is refused with 403 person_unknown. **


```http request
GET https://api.revenexx.com/v1/signals/my/hints/{id}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a hint. |  |


```http request
POST https://api.revenexx.com/v1/signals/my/hints/{id}/dismiss
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a hint. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/signals/my/hints/{id}/done
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a hint. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/signals/my/hints/{id}/snooze
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a hint. |  |
| hours | integer | Or how many hours from now. |  |
| until | string | When the hint comes back. |  |


```http request
GET https://api.revenexx.com/v1/signals/my/mutes
```


```http request
PUT https://api.revenexx.com/v1/signals/my/mutes
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| rules | array | The rule keys to mute; the rest are unmuted. |  |


```http request
GET https://api.revenexx.com/v1/signals/rules
```

** Seeds the ten rules when the tenant has none. A rule whose app is not installed, or whose read the tenant did not consent to, is answered as unavailable with the app it needs. **


```http request
POST https://api.revenexx.com/v1/signals/rules/defaults
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
PUT https://api.revenexx.com/v1/signals/rules/{id}/settings
```

** The write of the Cockpit form Signals › Rules › one rule. A null for a threshold the rule does not have is dropped (the form nulls the fields it hides); a value for one is refused (400 not_a_threshold_of_this_rule), so is one out of range (400 invalid_threshold) and a rule other than the row's (400 rule_mismatch). Answers the row as stored. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a stored rule row (rule_settings). |  |
| days | integer | Days: before expiry (rule 2), to the end of the bonus period (rule 5), working days waited (rule 8). |  |
| enabled | boolean | On or off. |  |
| factor | number | How many times the usual gap between orders counts as a break (rule 4). |  |
| min_orders | integer | Orders in the last year a customer needs before rule 4 looks at them. |  |
| min_value | number | Lowest cart value that makes a hint (rule 3). |  |
| percent | number | Percent below the next bonus tier (rule 5). |  |
| priority | integer | 1 to 99; 1 is the highest. |  |
| rule | string | The row's rule key; read only. |  |


```http request
GET https://api.revenexx.com/v1/signals/rules/{rule}
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| rule | string | **Required** One of the ten rule keys, e.g. quote_expiring. |  |


```http request
PUT https://api.revenexx.com/v1/signals/rules/{rule}
```

** A threshold the rule does not have is refused (400 not_a_threshold_of_this_rule), and so is one out of range (400 invalid_threshold). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| rule | string | **Required** One of the ten rule keys, e.g. quote_expiring. |  |
| days | integer | Days: before expiry (rule 2), to the end of the bonus period (rule 5), working days waited (rule 8). |  |
| enabled | boolean | On or off. |  |
| factor | number | How many times the usual gap between orders counts as a break (rule 4). |  |
| min_orders | integer | Orders in the last year a customer needs before rule 4 looks at them. |  |
| min_value | number | Lowest cart value that makes a hint (rule 3). |  |
| percent | number | Percent below the next bonus tier (rule 5). |  |
| priority | integer | 1 to 99; 1 is the highest. |  |


```http request
POST https://api.revenexx.com/v1/signals/rules/{rule}/dry-run
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| rule | string | **Required** One of the ten rule keys, e.g. quote_expiring. |  |
| days | integer | Days: before expiry (rule 2), to the end of the bonus period (rule 5), working days waited (rule 8). |  |
| factor | number | How many times the usual gap between orders counts as a break (rule 4). |  |
| min_orders | integer | Orders in the last year a customer needs before rule 4 looks at them. |  |
| min_value | number | Lowest cart value that makes a hint (rule 3). |  |
| percent | number | Percent below the next bonus tier (rule 5). |  |


```http request
POST https://api.revenexx.com/v1/signals/run
```

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/signals/team/counts
```

** A sales user needs revenexx.signals.team.read: at the level all every team is answered, below it only their own team. An operator reads every team and the unassigned count. **

