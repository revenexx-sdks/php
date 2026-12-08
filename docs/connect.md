# Connect Service


```http request
POST https://api.revenexx.com/v1/connect/tokens
```

** Called by an app, with the platform's app context, for a connection its own manifest declares under `connections`. The tenant is the credential's; provider and scopes come from the declaration, and `scopes` can only narrow them. The answer is never cached by the gateway and carries `Cache-Control: no-store`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | The connection's `key` in the app's manifest. |  |
| scopes | array | Only these of the declared scopes. Omit for all of them. |  |

