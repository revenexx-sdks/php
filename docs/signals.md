# Signals Service


```http request
POST https://api.revenexx.com/v1/signals/cleanup
```

** Permanently deletes hints that were done, dismissed or resolved longer ago than the tenant setting `retention_days` (default 90), and briefings of that age. Open and snoozed hints are kept. Once a hint is deleted, the same cause can raise it again. One call deletes at most 5000 hints of each closed state. A sales user is refused with 403 `operators_only`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/signals/hints
```

** Returns the open and snoozed hints of all customers, by priority and then newest first. `unassigned=true` keeps only the hints nobody has been given. `page.total` is the number of hints that match; at most 5000 are read. A sales user is refused with 403 `operators_only`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| unassigned | boolean | Only the hints of customers nobody carries. |  |
| limit | integer | Page size (default 100). |  |
| offset | integer | Row offset. |  |


```http request
POST https://api.revenexx.com/v1/signals/hints/{id}/take
```

** Makes the Cockpit user the recipient of an unassigned hint, so it appears among their own hints. A hint that is closed or unknown answers 404, and one that already has a recipient 409 `not_unassigned`. A sales user is refused with 403 `operators_only`. **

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

** Returns one hint of the caller with the figures that caused it in `facts`, closed hints included. An unknown id and another person's hint both answer 404. A call that names no person is refused with 403 `person_unknown`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a hint. |  |


```http request
POST https://api.revenexx.com/v1/signals/my/hints/{id}/dismiss
```

** Closes the hint with state `dismissed`, for a hint the caller will not act on. The same cause does not raise a new hint for the caller while the closed one is kept. A hint that is already closed is refused with 409 `hint_closed`, and another person's hint answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a hint. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/signals/my/hints/{id}/done
```

** Closes the hint with state `done`. The same cause does not raise a new hint for the caller while the closed one is kept. A hint that is already closed is refused with 409 `hint_closed`, and another person's hint answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a hint. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/signals/my/hints/{id}/snooze
```

** Hides the hint from the caller's list until the given moment; send `until` or `hours`, and `until` wins when both are sent. A missing, past or more than 30 days distant moment is refused with 400 `invalid_value`. Snoozing a snoozed hint replaces the moment. A closed hint is refused with 409 `hint_closed`, and another person's hint answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The id of a hint. |  |
| hours | integer | Or how many hours from now. |  |
| until | string | When the hint comes back. |  |


```http request
GET https://api.revenexx.com/v1/signals/my/mutes
```

** Returns the keys of the rules the caller has muted, in rule order; the list is empty when none is muted. A call that names no person is refused with 403 `person_unknown`. **


```http request
PUT https://api.revenexx.com/v1/signals/my/mutes
```

** Replaces the caller's muted rules with the list sent, so send every rule that should stay muted; an empty list unmutes all. A muted rule creates no new hint for the caller, and hints already open stay. A missing list or an unknown key is refused with 400 `invalid_value`, and a call that names no person with 403 `person_unknown`. **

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

** Creates the rows of the rules the tenant does not have yet, with the shipped thresholds and priority, and switched on. A rule that already has a row stays untouched, so a repeat answers `seeded` 0. A sales user is refused with 403 `operators_only`. **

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

** Returns one rule with its switch, priority, current and shipped thresholds, and whether the apps it reads can be read now. Like the list, it first creates any missing rule rows. A key that is not one of the ten rules answers 404 `unknown_rule`. **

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

** Tries the stored rule with the thresholds in the body, also when the rule is off. `count` leaves out hints that already exist for the same cause and person, and for `promotion_fits` it covers only promotions no run has looked at yet. `count` is null for a rule that fires on events or cannot be read. A threshold the rule does not have is refused with 400 `not_a_threshold_of_this_rule`, one out of range with 400 `invalid_threshold`. **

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

** Does what the hourly schedule does: opens snoozed hints whose time has passed, creates hints for new causes of the hourly rules and sends the notices that go with them. Open hints whose cause is gone are closed as `resolved`. A rule that is off, unavailable or unreadable is skipped. A sales user is refused with 403 `operators_only`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
GET https://api.revenexx.com/v1/signals/team/counts
```

** A sales user needs revenexx.signals.team.read: at the level all every team is answered, below it only their own team. An operator reads every team and the unassigned count. **

