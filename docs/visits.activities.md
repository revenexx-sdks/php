# VisitsActivities Service


```http request
GET https://api.revenexx.com/v1/visits/activities
```

** Notes and calls, newest first: a sales user's own and those of the customers in the scope of their right to read activities; a Cockpit user all. `organization_id` gives one customer's activities for the timeline; `owner` one person's. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as column.asc or column.desc. |  |
| organization_id | string | Only this customer. |  |
| contact_id | string | Only this contact. |  |
| owner | string | Only this owner (person reference). |  |
| kind | string | Only this kind. |  |
| from | string | Happened at or after this moment. |  |
| to | string | Happened before this moment. |  |


```http request
POST https://api.revenexx.com/v1/visits/activities
```

** Logs a note or a call without an appointment, owned by the caller (a Cockpit user may name another owner). Files one line of kind note or call in the customer timeline, and with `follow_up` one task. Safe to send twice with the same client_id: the repeat answers the activity with 200 and files what the first could not. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| client_id | string | A UUID the device made; the same create twice answers the activity that exists, with 200. |  |
| contact_id | string | The contact, if any. |  |
| contact_name | string | The contact's name, for the device and the Cockpit. |  |
| follow_up | object | An optional follow-up: a task in the one task list, assigned to the owner and linked to the activity (link_kind activity). A sales user needs the right to manage tasks. |  |
| kind | string | A note or a call. |  |
| occurred_at | string | When it happened; default now. |  |
| organization_id | string | The customer; a sales user only one in the scope of their right to log activities. |  |
| owner | string | The owner, as a person reference. A sales user may name only themselves; a Cockpit user anybody. |  |
| text | string | What was said or noted; the first line is the subject of the timeline line. |  |


```http request
GET https://api.revenexx.com/v1/visits/activities/{id}
```

** One activity in reach; outside the scope it does not exist (404). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The activity. |  |

