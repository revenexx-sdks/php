# PipelineOpportunities Service


```http request
GET https://api.revenexx.com/v1/pipeline/opportunities
```

** The opportunities the caller reaches: a sales user those they own and those of customers in the scope of their read right; a Cockpit user all. Queues: open, closing_this_month, overdue, stuck, needs_attention, unassigned, owner_inactive, won, lost, trash (trash needs the delete right). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort as column.asc or column.desc. |  |
| pipeline_id | string | Only this pipeline. |  |
| stage_id | string | Only this stage. |  |
| status | string | Only this status. |  |
| owner | string | Only this owner. |  |
| organization_id | string | Only this customer. |  |
| contact_id | string | Only this person. |  |
| queue | string | A queue. |  |
| close_from | string | Expected close on or after. |  |
| close_to | string | Expected close on or before. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/opportunities
```

** Creates an open opportunity for a customer in the caller's scope, or for a person. The caller owns it; naming another owner needs the assign right. The probability is the stage's. With client_id, a repeat by the same person answers the existing opportunity with 200. Files one line in the customer's timeline and moves the person's funnel stage to opportunity, never backwards. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| client_id | string | A UUID the device made. |  |
| contact_id | string | The person; their customer is taken when none is named. |  |
| currency | string | ISO 4217; default the pipeline's. |  |
| estimate | number | The estimated value. |  |
| expected_close_on | string | Expected close date. |  |
| next_step | string | The next step. |  |
| organization_id | string | The customer; or name a person. |  |
| owner | string | The owner; default the caller. |  |
| owner_name | string | The owner's name. |  |
| pipeline_id | string | The pipeline; default the default pipeline. |  |
| source | string | Where it came from, free text. |  |
| stage_id | string | An open stage of it; default its first. |  |
| title | string | What might be sold. |  |


```http request
DELETE https://api.revenexx.com/v1/pipeline/opportunities/{id}
```

** Moves it to the trash: it leaves every list, board and figure, and can be restored. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |


```http request
GET https://api.revenexx.com/v1/pipeline/opportunities/{id}
```

** One opportunity in reach with its interests and linked quotes; outside the scope it does not exist (404). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |


```http request
PUT https://api.revenexx.com/v1/pipeline/opportunities/{id}
```

** Changes the title, estimate, currency, expected close date, next step or source, based on a version. A won or lost opportunity changes only its next step. The probability, the owner and the stage change elsewhere. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| base_version | integer | The version this change was based on; an outdated one answers 409 version_conflict with the opportunity as it is. Without it the change applies to the opportunity as it is now. |  |
| contact_id | string | The person; their customer is taken when none is named. |  |
| currency | string | ISO 4217; default the pipeline's. |  |
| estimate | number | The estimated value. |  |
| expected_close_on | string | Expected close date. |  |
| next_step | string | The next step. |  |
| organization_id | string | The customer; or name a person. |  |
| pipeline_id | string | The pipeline; default the default pipeline. |  |
| source | string | Where it came from, free text. |  |
| stage_id | string | An open stage of it; default its first. |  |
| title | string | What might be sold. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/opportunities/{id}/assign
```

** Sets the owner (or null for nobody), takes it out of the queue owner inactive and tells the new owner when somebody else gave it. Publishes opportunity.owner_changed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| base_version | integer | The version this change was based on; an outdated one answers 409 version_conflict with the opportunity as it is. Without it the change applies to the opportunity as it is now. |  |
| owner | string | The new owner. |  |
| owner_name | string | Their name. |  |


```http request
GET https://api.revenexx.com/v1/pipeline/opportunities/{id}/history
```

** Every stage entered, in time order: from, to, when, who or automation, why, the value, currency and probability at entry, and the days in the stage. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |


```http request
GET https://api.revenexx.com/v1/pipeline/opportunities/{id}/interests
```

** The unpriced list of products or categories with a quantity, and the opportunity's version to save it against. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |


```http request
PUT https://api.revenexx.com/v1/pipeline/opportunities/{id}/interests
```

** Replaces the list (at most 100): each names a product or a category with a positive quantity, never a price. The list never changes the value. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| base_version | integer | The version this change was based on; an outdated one answers 409 version_conflict with the opportunity as it is. Without it the change applies to the opportunity as it is now. |  |
| items | array | The whole list. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/opportunities/{id}/lose
```

** Puts it in its pipeline's lost stage with a reason from the list (required while the tenant asks for one) and a note. A lost one is answered unchanged. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| base_version | integer | The version this change was based on; an outdated one answers 409 version_conflict with the opportunity as it is. Without it the change applies to the opportunity as it is now. |  |
| lost_note | string | A note. |  |
| lost_reason | string | A code of the loss reasons. |  |
| stage_id | string | The target stage. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/opportunities/{id}/move
```

** Moves an open opportunity between open stages, forward or back, also into another pipeline (cause pipeline_changed). A move never closes: won and lost go through win and lose. A move to the stage it stands in changes nothing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| base_version | integer | The version this change was based on; an outdated one answers 409 version_conflict with the opportunity as it is. Without it the change applies to the opportunity as it is now. |  |
| stage_id | string | The target stage. |  |


```http request
GET https://api.revenexx.com/v1/pipeline/opportunities/{id}/quotes
```

** The linked quotes with their number, status, total under the pipeline's value basis, currency, validity and which is primary. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/opportunities/{id}/quotes
```

** Links a quote of the same customer (or, for a person alone, the same person) that the caller can read. A quote belongs to at most one opportunity. The first link is primary. Clears the flag quote_ended. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| base_version | integer | The version this change was based on; an outdated one answers 409 version_conflict with the opportunity as it is. Without it the change applies to the opportunity as it is now. |  |
| quote_id | string | The quote. |  |


```http request
DELETE https://api.revenexx.com/v1/pipeline/opportunities/{id}/quotes/{quote_id}
```

** Removes the link. Unlinking the primary quote makes the most recently sent open one primary; with no quote left the value is the estimate. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| quote_id | string | **Required** The quote. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/opportunities/{id}/quotes/{quote_id}/primary
```

** Makes the linked quote primary; the value follows it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| quote_id | string | **Required** The quote. |  |
| base_version | integer | The version this change was based on; an outdated one answers 409 version_conflict with the opportunity as it is. Without it the change applies to the opportunity as it is now. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/opportunities/{id}/reopen
```

** Opens it again in the stage it was closed from, or in the open stage named. An open one is answered unchanged. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| base_version | integer | The version this change was based on; an outdated one answers 409 version_conflict with the opportunity as it is. Without it the change applies to the opportunity as it is now. |  |
| stage_id | string | An open stage of its pipeline. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/opportunities/{id}/restore
```

** Brings it back into its stage with its history, interests and linked quotes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |


```http request
POST https://api.revenexx.com/v1/pipeline/opportunities/{id}/win
```

** Puts it in its pipeline's won stage, whatever the won rule, with the cause manual. A won one is answered unchanged. Files a timeline line, moves the person's funnel stage to customer, publishes opportunity.won. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The opportunity. |  |
| base_version | integer | The version this change was based on; an outdated one answers 409 version_conflict with the opportunity as it is. Without it the change applies to the opportunity as it is now. |  |
| stage_id | string | The target stage. |  |

