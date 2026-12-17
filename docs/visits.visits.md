# VisitsVisits Service


```http request
GET https://api.revenexx.com/v1/visits/visits
```

** The visits the caller reaches, newest first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as column.asc or column.desc. |  |
| owner | string | Only this owner. |  |
| organization_id | string | Only this customer. |  |
| state | string | Only this state. |  |
| purpose | string | Only this purpose. |  |
| outcome | string | Only this outcome. |  |
| appointment_id | string | Only the visit of this appointment. |  |
| report_state | string | Only this report state. |  |
| visit_date | string | Only this day. |  |


```http request
POST https://api.revenexx.com/v1/visits/visits
```

** Records a visit at a customer in scope, from an appointment or unplanned, with a purpose from the tenant's list and at least one contact. The start time is stored only while the tenant records visit times. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| appointment_id | string | The appointment it comes from. |  |
| client_id | string | A UUID the device made. |  |
| contacts | array | The contacts met; at least one. |  |
| organization_id | string | The customer; taken from the appointment when absent. |  |
| owner | string | A Cockpit user may record for another person. |  |
| place_latitude | number | Latitude of the place. |  |
| place_longitude | number | Longitude of the place. |  |
| purpose | string | A purpose from the tenant's value list. |  |
| started_at | string | When it started; default now. |  |
| visit_date | string | The day; default today. |  |


```http request
GET https://api.revenexx.com/v1/visits/visits/{id}
```

** One visit in reach. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The visit. |  |


```http request
POST https://api.revenexx.com/v1/visits/visits/{id}/cancel
```

** Cancels a visit opened by mistake; refused once its report is submitted. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The visit. |  |
| reason | string | Why. |  |


```http request
GET https://api.revenexx.com/v1/visits/visits/{id}/check-ins
```

** Visible to the person, a manager whose team scope covers them, and Cockpit users; anybody else reads 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The visit. |  |


```http request
POST https://api.revenexx.com/v1/visits/visits/{id}/check-ins
```

** One tap on arrival or on leaving, by the visit's owner, with at most one location. What is stored follows the recording policy: nothing while check-in is off (409), the time only, or one location — as coordinates, or only whether the person was near the customer. Publishes no event. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The visit. |  |
| accuracy_m | number | Accuracy in metres. |  |
| at | string | When; default now. |  |
| client_id | string | A UUID the device made. |  |
| kind | string | Arrival or departure. |  |
| latitude | number | Latitude of the one location. |  |
| longitude | number | Longitude of the one location. |  |


```http request
POST https://api.revenexx.com/v1/visits/visits/{id}/complete
```

** Completes an open visit with an outcome; marks its appointment done; publishes visit.completed without times or places. Refused with 409 report_required while the tenant requires a submitted report. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The visit. |  |
| ended_at | string | When it ended; default now. |  |
| outcome | string | An outcome from the tenant's value list. |  |

