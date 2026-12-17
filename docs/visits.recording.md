# VisitsRecording Service


```http request
GET https://api.revenexx.com/v1/visits/recording-policies
```

** The tenant's one recording policy, created with the defaults on first read. **


```http request
GET https://api.revenexx.com/v1/visits/recording-policies/{id}
```

** The one policy. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The policy. |  |


```http request
PUT https://api.revenexx.com/v1/visits/recording-policies/{id}
```

** Cockpit users only. Switching a recording off needs on_switch_off: keep (until the retention period ends) or delete (now); without it 422 choice_required. Recording stops at once. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The policy. |  |
| changed_by | string | Ignored. |  |
| check_in | string | Check-in. |  |
| on_switch_off | string | What happens to recorded data when a switch goes off. |  |
| record_times | boolean | Record visit times. |  |
| retention_days | integer | Days. |  |
| store_coordinates | boolean | Store coordinates. |  |
| version | integer | Ignored; the Cockpit form sends it. |  |

