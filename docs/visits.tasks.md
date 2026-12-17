# VisitsTasks Service


```http request
GET https://api.revenexx.com/v1/visits/tasks
```

** The one task list: a sales user's own and those in the scope of their right to read tasks; a Cockpit user all. `reassign=true` is the queue to re-assign. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as column.asc or column.desc. |  |
| assignee | string | Only this assignee. |  |
| state | string | Only this state. |  |
| organization_id | string | Only this customer. |  |
| contact_id | string | Only this contact. |  |
| link_kind | string | Only this link kind. |  |
| link_id | string | Only this linked record. |  |
| source | string | Only this source. |  |
| reassign | boolean | The queue to re-assign. |  |
| contact_event_id | string | The task of this timeline follow-up. |  |
| due_before | string | Due at or before this moment. |  |


```http request
POST https://api.revenexx.com/v1/visits/tasks
```

** A task for oneself, or with the assign right for another person, who is told. A task naming a contact files one plain line in the customer timeline. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| assignee | string | The assignee; default the caller. Another person needs the assign right. |  |
| client_id | string | A UUID the device made. |  |
| contact_id | string | The contact; files a line in the customer timeline. |  |
| contact_name | string | The contact's name. |  |
| due_at | string | When it is due. |  |
| link_id | string | The id it points at. |  |
| link_kind | string | What the task points at. |  |
| note | string | A note. |  |
| organization_id | string | The customer. |  |
| remind_at | string | When to remind. |  |
| title | string | The title. |  |


```http request
GET https://api.revenexx.com/v1/visits/tasks/{id}
```

** One task in reach. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The task. |  |


```http request
PUT https://api.revenexx.com/v1/visits/tasks/{id}
```

** Changes title, note, dates or link, based on the version read. A done task is refused with 409 task_done: done wins. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The task. |  |
| assignee | string | The assignee; default the caller. Another person needs the assign right. |  |
| client_id | string | A UUID the device made. |  |
| contact_id | string | The contact; files a line in the customer timeline. |  |
| contact_name | string | The contact's name. |  |
| due_at | string | When it is due. |  |
| link_id | string | The id it points at. |  |
| link_kind | string | What the task points at. |  |
| note | string | A note. |  |
| organization_id | string | The customer. |  |
| remind_at | string | When to remind. |  |
| title | string | The title. |  |
| version | integer | The version this change was based on; an outdated one answers 409 version_conflict. Without it the change applies to the record as it is now (a Cockpit form). |  |


```http request
POST https://api.revenexx.com/v1/visits/tasks/{id}/assign
```

** Sets the assignee (a person reference; null sends it to the queue, Cockpit users only). The new assignee is told unless they assigned it themselves. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The task. |  |
| assignee | string | The new assignee. |  |


```http request
POST https://api.revenexx.com/v1/visits/tasks/{id}/done
```

** Idempotent; publishes task.done; ticks the timeline follow-up the task was adopted from. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The task. |  |


```http request
POST https://api.revenexx.com/v1/visits/tasks/{id}/reopen
```

** Open again, without a done time. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The task. |  |

