# VisitsCalendar Service


```http request
GET https://api.revenexx.com/v1/visits/calendar/accounts
```

** The tenant's account: the Connect connection id (null until one is named), the group, and whether the restriction is proven. No credential. **


```http request
POST https://api.revenexx.com/v1/visits/calendar/accounts/connect
```

** Names the mailbox group, a mailbox inside it and one outside it, and optionally the Connect connection. With a connection it verifies: sync starts only when the inside mailbox is reached and the outside one refused. Without one the account stays unverified (`no_connection`) and appointments are kept without calendar sync. While the app declares no calendar connection, nothing is verified and the account stays unverified (`calendar_unavailable`). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| connection_id | string | The connection in Connect. Optional: without it the account is kept unverified with the reason `no_connection` and nothing syncs. |  |
| group_id | string | The mailbox group the consent is restricted to. |  |
| group_name | string | Its name. |  |
| inside_mailbox | string | A mailbox of the group. |  |
| outside_mailbox | string | A mailbox outside the group. |  |


```http request
POST https://api.revenexx.com/v1/visits/calendar/accounts/{id}/disconnect
```

** Sync stops; appointments stay. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The account. |  |


```http request
POST https://api.revenexx.com/v1/visits/calendar/accounts/{id}/verify
```

** Re-runs the proof. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The account. |  |


```http request
GET https://api.revenexx.com/v1/visits/calendar/busy
```

** Start and end of the caller's other mailbox events; never a title or text. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| from | string | From. |  |
| to | string | Until. |  |

