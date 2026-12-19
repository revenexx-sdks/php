# HelpOnboarding Service


```http request
GET https://api.revenexx.com/v1/help/customers/{organization_id}/onboarding
```

** Per contact the start checklist and the tours, whether a prepared list was used, and the tours a sales user can show. A sales user needs revenexx.help.onboarding.read and the customer in its scope. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| organization_id | string | **Required** The customer. |  |
| lang | string | The language, e.g. `de` or `de-DE`. A missing text answers in English, then German. |  |

