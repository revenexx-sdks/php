# VisitsTeam Service


```http request
GET https://api.revenexx.com/v1/visits/team/summary
```

** Per person in the caller's team scope (all for a Cockpit user): visits completed, appointments planned, reports submitted, tasks open and done, activities logged. Refused with 409 team_view_off while the tenant switched the team view off. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| from | string | First day; default 30 days back. |  |
| to | string | Last day; default today. |  |

