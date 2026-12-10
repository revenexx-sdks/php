# CustomersFollowUps Service


```http request
PUT https://api.revenexx.com/v1/customers/contact_events/{id}
```

** Changes who does a follow-up (`assignee`), when it is due (`due_at`) and when it was done (`done_at`) — the address every Cockpit surface edits an entry through. Send only what changes; `null` clears a field: a cleared `done_at` reopens the follow-up, a cleared `due_at` makes it a plain entry again. What was filed stays as filed: `contact_id`, `organization_id`, `kind`, `name`, `subject`, `payload`, `actor` and `occurred_at` — and the store's `id` and `created_at` — are accepted when sent back exactly as stored (a form echoing the whole entry) and refused when they differ. Only a follow-up — a task, or an entry that has a due date once this write lands — can carry `done_at`. A write that changes something publishes `contact_event.updated` with the entry as it stands, the fields that changed and their values before; a write that changes nothing answers the entry as it is and publishes nothing. A SALES USER needs `revenexx.customers.activities.manage` and reaches only the people, companies and entries of the organizations in their data scope for that key, and the people they own (`owner_id` is their code) with their entries: any other one is a 404, and nothing is written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The timeline entry. |  |
| assignee | string | Who does the follow-up — a name or a sales-rep code. Free text; null or empty clears it. |  |
| done_at | string | When the follow-up was done. Null reopens it. POST /customers/contact_events/{id}/done stamps it with now. |  |
| due_at | string | When the follow-up is due. Null makes the entry a plain one again. |  |


```http request
POST https://api.revenexx.com/v1/customers/contact_events/{id}/done
```

** A follow-up — a task, or any entry with a due date — is done: `done_at` is set and it leaves every list of open tasks. The entry stays on the timeline as it was filed, and `contact_event.updated` is published with the entry, `changed: ["done_at"]` and the value before. Done twice answers the entry as it is and publishes nothing. A SALES USER needs `revenexx.customers.activities.manage` and reaches only the people, companies and entries of the organizations in their data scope for that key, and the people they own (`owner_id` is their code) with their entries: any other one is a 404, and nothing is written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The timeline entry. |  |

