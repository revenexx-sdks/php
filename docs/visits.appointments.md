# VisitsAppointments Service


```http request
GET https://api.revenexx.com/v1/visits/appointments
```

** The appointments the caller reaches: a sales user their own and those of the customers and people in the scope of their right to read appointments; a Cockpit user all. `reassign=true` is the queue of appointments to re-assign. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as column.asc or column.desc. |  |
| owner | string | Only this owner (person reference). |  |
| organization_id | string | Only this customer. |  |
| state | string | Only this state. |  |
| kind | string | Only this kind. |  |
| reassign | boolean | The queue to re-assign. |  |
| visit_id | string | Only the appointment of this visit. |  |
| calendar_state | string | Only this calendar state. |  |
| from | string | Starting at or after this moment. |  |
| to | string | Starting before this moment. |  |


```http request
POST https://api.revenexx.com/v1/visits/appointments
```

** Plans a slot with a customer in the caller's scope. A sales user owns it; a Cockpit user owns it or names an owner, and planning for a sales user needs the setting operators_plan_for_sales_users. The owner is told when somebody else planned it. With client_id, a repeat answers the existing appointment with 200. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| city | string | The city of the place. |  |
| client_id | string | A UUID the device made; the same create twice answers the appointment that exists. |  |
| contact_id | string | The contact, if any. |  |
| contact_name | string | The contact's name, for the calendar and the device. |  |
| ends_at | string | When it ends; default one hour after the start. |  |
| kind | string | Visit, call or online meeting. Default visit. |  |
| note | string | A note. |  |
| organization_id | string | The customer. |  |
| owner | string | The owner, as a person reference. A sales user may name only themselves; a Cockpit user anybody. |  |
| place_latitude | number | Latitude of the place, for nearness at check-in. |  |
| place_longitude | number | Longitude of the place. |  |
| starts_at | string | When it starts. |  |
| street | string | The street of the place. |  |
| title | string | A title. |  |


```http request
GET https://api.revenexx.com/v1/visits/appointments/{id}
```

** One appointment in reach; outside the scope it does not exist (404). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The appointment. |  |


```http request
PUT https://api.revenexx.com/v1/visits/appointments/{id}
```

** Changes an open appointment, based on the version it was read at. `state` may be set to confirmed or missed (only a person sets missed). A new owner takes it out of the queue to re-assign. The owner is told when somebody else changed it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The appointment. |  |
| city | string | The city of the place. |  |
| client_id | string | A UUID the device made; the same create twice answers the appointment that exists. |  |
| contact_id | string | The contact, if any. |  |
| contact_name | string | The contact's name, for the calendar and the device. |  |
| ends_at | string | When it ends; default one hour after the start. |  |
| kind | string | Visit, call or online meeting. Default visit. |  |
| note | string | A note. |  |
| organization_id | string | The customer. |  |
| owner | string | The owner, as a person reference. A sales user may name only themselves; a Cockpit user anybody. |  |
| place_latitude | number | Latitude of the place, for nearness at check-in. |  |
| place_longitude | number | Longitude of the place. |  |
| starts_at | string | When it starts. |  |
| state | string | The new state. |  |
| street | string | The street of the place. |  |
| title | string | A title. |  |
| version | integer | The version this change was based on; an outdated one answers 409 version_conflict. Without it the change applies to the record as it is now (a Cockpit form). |  |


```http request
POST https://api.revenexx.com/v1/visits/appointments/{id}/cancel
```

** Cancels an open appointment with an optional reason; it stays readable. Cancelling twice answers it unchanged; the calendar event is removed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The appointment. |  |
| reason | string | Why. |  |


```http request
GET https://api.revenexx.com/v1/visits/planner
```

** Dated items between two dates (to inclusive, at most 62 days): appointments, due tasks and the owner's busy times (start and end only). The shape the Cockpit calendar view reads. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| from | string | First day. |  |
| to | string | Last day, inclusive. |  |
| owner | string | Only this owner (person reference). |  |

