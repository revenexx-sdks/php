# VisitsMy Service


```http request
GET https://api.revenexx.com/v1/visits/agenda
```

** The caller's own appointments of the day in time order, tasks due by its end, open visits, and busy times. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| date | string | The day; default today. |  |


```http request
GET https://api.revenexx.com/v1/visits/my/recording
```

** Every recording in plain words, whether it is on, who can see it, and the retention period. No setting switches this answer off. **

