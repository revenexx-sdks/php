# VisitsReports Service


```http request
GET https://api.revenexx.com/v1/visits/reports
```

** Reports in reach. A colleague reaching a report only through a shared customer reads submitted reports, while the tenant lets colleagues read them. A draft past the tenant's deadline is marked overdue. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as column.asc or column.desc. |  |
| visit_id | string | Only this visit's versions. |  |
| state | string | Only this state. |  |
| owner | string | Only this author. |  |
| organization_id | string | Only this customer. |  |
| template_code | string | Only this template. |  |
| overdue | boolean | Only drafts past the deadline (true). |  |


```http request
GET https://api.revenexx.com/v1/visits/visits/{id}/report
```

** The latest version, or the one named by `version`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The visit. |  |
| version | integer | A report version. |  |


```http request
PUT https://api.revenexx.com/v1/visits/visits/{id}/report
```

** Writes the draft: answers keyed by the template's fields, a summary, photo ids. Refused once submitted (409 report_submitted); a correction is amend. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The visit. |  |
| answers | object | Answers keyed by field. |  |
| client_id | string | A UUID the device made for the first draft. |  |
| photos | array | Storage file ids. |  |
| summary | string | A summary line. |  |
| template_id | string | The template; default the tenant's default. |  |


```http request
POST https://api.revenexx.com/v1/visits/visits/{id}/report/amend
```

** Creates the next version as a draft that names the version it replaces. Submitting it marks the earlier one superseded; the earlier version stays readable. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The visit. |  |


```http request
POST https://api.revenexx.com/v1/visits/visits/{id}/report/submit
```

** Freezes the draft after checking the template's required fields (422 report_incomplete names them), files the one timeline line of the visit in the customers app (first submit only), and publishes visit_report.submitted. A repeat answers the submitted report. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The visit. |  |

