# Marketplace Service


```http request
GET https://api.revenexx.com/v1/marketplace/installed
```

** The apps, Cubes, integrations and themes the tenant has installed, each with the version it runs and whether it is active or suspended. The tenant is the one the credential belongs to; there is no way to ask about another. Kept for up to a minute. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| kind | string | Only this kind. Omit for all four. Any other value, or any other parameter, is refused with `400`. |  |

