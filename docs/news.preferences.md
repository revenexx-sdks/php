# NewsPreferences Service


```http request
GET https://api.revenexx.com/v1/news/my/preferences
```

** The person's settings per category and channel, quiet hours and digest, as the messaging service keeps them for the person the gateway named. **


```http request
PUT https://api.revenexx.com/v1/news/my/preferences
```

** Only what the body names changes: `choices[]` (`{app, category, channel, enabled}`, `enabled: null` back to the default), `quiet_hours` (`{start, end}` or null), `digest` (`{enabled}` or null). Any other field — a person above all — is refused with 422. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| choices | array |  |  |
| digest | object |  |  |
| quiet_hours | object |  |  |

