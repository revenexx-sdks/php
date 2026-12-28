# CampaignsTasks Service


```http request
GET https://api.revenexx.com/v1/campaigns/assignees
```

** The active members of the tenant's Cockpit team — the people who sign in to its Cockpit, not the shop's buyers or sales reps — sorted by name; a member without a name is named by the user id and listed last. Read through the gateway's team read, which needs this app's `identity: team` grant consented to by the tenant. What the assignee picker of a task offers. **


```http request
GET https://api.revenexx.com/v1/campaigns/tasks
```

** List campaign tasks **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| campaign_id | string | Keep only rows whose `campaign_id` equals this. |  |
| title | string | Keep only rows whose `title` equals this. |  |
| notes | string | Keep only rows whose `notes` equals this. |  |
| assignee | string | Keep only rows whose `assignee` equals this. |  |
| assignee_user_id | string | Keep only rows whose `assignee_user_id` equals this. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/tasks
```

** Adds a task to a campaign. `title` and `campaign_id` are required, and a campaign that does not exist or is in the trash is refused with 400. With an `assignee_user_id` the assignee name is taken from the Cockpit team. An unknown or inactive member is refused with 400, and nothing is written when the team cannot be read (403 or 502). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| assignee | string | The name of whoever does it. Written from the tenant's Cockpit team when `assignee_user_id` is set, and a sent name is ignored while it is; free text only on a task without a user, such as one from before that holds the name typed at the time. |  |
| assignee_user_id | string | The member of the tenant's Cockpit team who does it (their user id), as `GET /campaigns/assignees` lists them. Someone not in the team is refused with 400 `unknown_user`, a member who is no longer active with 400 `inactive_user`. Setting it writes `assignee`; emptying it empties both. An empty string is stored as null. |  |
| campaign_id | string | The campaign this row belongs to. |  |
| done_at | string | When it was ticked off. Empty while open. |  |
| due_at | string | When it is due. A task with a due date appears on the calendar. |  |
| notes | string | Anything else the assignee needs. |  |
| title | string | What has to be done. |  |


```http request
DELETE https://api.revenexx.com/v1/campaigns/tasks/{id}
```

** Removes the task for good. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/campaigns/tasks/{id}
```

** Returns one task with its assignee, due date and, once ticked off, `done_at`. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/campaigns/tasks/{id}
```

** Changes the fields the body names. A task cannot move to another campaign (400), and `title` cannot be emptied (400). Picking another `assignee_user_id` checks the Cockpit team and writes the name, and an empty value removes the assignee. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| assignee | string | The name of whoever does it. Written from the tenant's Cockpit team when `assignee_user_id` is set, and a sent name is ignored while it is; free text only on a task without a user, such as one from before that holds the name typed at the time. |  |
| assignee_user_id | string | The member of the tenant's Cockpit team who does it (their user id), as `GET /campaigns/assignees` lists them. Someone not in the team is refused with 400 `unknown_user`, a member who is no longer active with 400 `inactive_user`. Setting it writes `assignee`; emptying it empties both. An empty string is stored as null. |  |
| campaign_id | string | The campaign this row belongs to. |  |
| done_at | string | When it was ticked off. Empty while open. |  |
| due_at | string | When it is due. A task with a due date appears on the calendar. |  |
| notes | string | Anything else the assignee needs. |  |
| title | string | What has to be done. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/tasks/{id}/complete
```

** Stamps done_at now. A task already done keeps its first stamp. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
POST https://api.revenexx.com/v1/campaigns/tasks/{id}/reopen
```

** Clears `done_at`, so the task is open again. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |

