# Auth Service


```http request
GET https://api.revenexx.com/v1/auth/app-config
```

** What a tenant's mobile app reads at its start, before anybody signs in: colours, start page, switches, texts, and the oldest version phones may still run. Public as a whole; needs no token. Send the ETag of the last answer as If-None-Match and 304 says that it still holds. Any client that is not the tenant's own answers 404. Rate-limited per IP. **


```http request
PUT https://api.revenexx.com/v1/auth/devices
```

** Registers a push device for the signed-in person's sign-in with the messaging service. The gateway adds the tenant, the client, the person and the sign-in; the client sends only the device. Ending the sign-in removes its devices. A device token that another sign-in in this tenant still holds stays there: 409 `device_held`, and nothing is moved; a token whose sign-in has ended is taken over. 503 `push_unavailable` when the messaging service cannot take it; try again later. 409 `push_not_provisioned` when push is not set up for the tenant; retrying does not help. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| device_id | string | The app's own id for the device, optional. |  |
| locale | string | The device's language for push texts, optional. |  |
| platform | string | ios is sent through APNs, android through FCM. |  |
| token | string | The device's push token from APNs or FCM. |  |


```http request
POST https://api.revenexx.com/v1/auth/devices/remove
```

** Forgets a push device of this sign-in, by its token. The same token on another sign-in is left alone. Idempotent. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| token | string | The device's push token. |  |


```http request
POST https://api.revenexx.com/v1/auth/logout
```

** Ends the role provider's session and revokes the sign-in's refresh tokens. Send the refresh token in the body, or the access token as a bearer. Signing out what has already ended answers the same. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| refresh_token | string | The refresh token last answered. |  |


```http request
GET https://api.revenexx.com/v1/auth/oauth/sales/connections
```

** The assistant software the sales user connected in this tenant and that still stands, newest first, and nobody else's. Called as the sales user: the Sales Companion sends the person's access token (`Authorization: Bearer`); a server such as the Sales Portal's sends the tenant's API key (`X-Revenexx-Api-Key`, `X-Revenexx-Tenant`) and names the person in `X-Revenexx-Principal` as `rep:<code>`, with a key that names `sales_user` among the subjects it asserts (a key asserting every subject does not count: 403 `subject_not_assertable`) and whose scopes reach the sales users' session check, e.g. `sales-reps.*` (otherwise 403 `key_scope_insufficient`). On a Site the Sales Portal's server sends the Site router's token for the tenant instead (`Authorization: Bearer`, a token the platform minted for a service user of the tenant, pinned to the tenant in `X-Revenexx-Tenant`, otherwise 403 `token_tenant_mismatch`) with the same `X-Revenexx-Principal`, and proves the sales user's own sign-in in `X-Revenexx-Sales-User-Id` and `X-Revenexx-Sales-Session-Id`: the user and session id of their sign-in, as sent to the session check. A sign-in that is missing, has ended or is another sales user's answers 401 `sales_session_invalid`. Any other credential answers 401; a sales user the tenant does not know, or knows as inactive, answers 403 (`rep_unknown`, `rep_inactive`). Exists only while the gateway signs sales users in to assistants; otherwise 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
DELETE https://api.revenexx.com/v1/auth/oauth/sales/connections/{id}
```

** Ends the connection at once: the software's tokens stop working, and the sign-in it held at the Sales Portal is ended. Another person's connection, or one in another tenant, answers 404. Called as the sales user: the Sales Companion sends the person's access token (`Authorization: Bearer`); a server such as the Sales Portal's sends the tenant's API key (`X-Revenexx-Api-Key`, `X-Revenexx-Tenant`) and names the person in `X-Revenexx-Principal` as `rep:<code>`, with a key that names `sales_user` among the subjects it asserts (a key asserting every subject does not count: 403 `subject_not_assertable`) and whose scopes reach the sales users' session check, e.g. `sales-reps.*` (otherwise 403 `key_scope_insufficient`). On a Site the Sales Portal's server sends the Site router's token for the tenant instead (`Authorization: Bearer`, a token the platform minted for a service user of the tenant, pinned to the tenant in `X-Revenexx-Tenant`, otherwise 403 `token_tenant_mismatch`) with the same `X-Revenexx-Principal`, and proves the sales user's own sign-in in `X-Revenexx-Sales-User-Id` and `X-Revenexx-Sales-Session-Id`: the user and session id of their sign-in, as sent to the session check. A sign-in that is missing, has ended or is another sales user's answers 401 `sales_session_invalid`. Any other credential answers 401; a sales user the tenant does not know, or knows as inactive, answers 403 (`rep_unknown`, `rep_inactive`). Exists only while the gateway signs sales users in to assistants; otherwise 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The connection's id, as the list answers it. |  |


```http request
GET https://api.revenexx.com/v1/auth/session
```

** The person behind the access token, as the role provider answers them now, with the tenant, client, subject type, principal and when the sign-in ends (`expires_at`; null for a client without an absolute lifetime, whose sign-in ends only unused, signed out or revoked). **


```http request
GET https://api.revenexx.com/v1/auth/tenants/{slug}
```

** Name, brand and sign-in methods of a tenant the client is active for, for the client's first screen. Needs no tenant header and no token. Any tenant the client is not active for — an unknown one included — answers 404. Says nothing about any person or address. Rate-limited per IP. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | **Required** The tenant's slug. |  |


```http request
POST https://api.revenexx.com/v1/auth/token
```

** Rotates the refresh token and answers a new pair, after the role provider confirms the session still stands. A refresh token presented a second time revokes the whole sign-in (`refresh_token_reused`); an ended session (the role provider answers 401) answers 401 `session_invalid`; any other refusal of the session check answers 503 `session_check_failed` and keeps the sign-in, so try again later; a client the tenant blocked answers 403 `client_not_active`. Every refresh renews the sign-in for the client's idle lifetime; it ends at the client's absolute lifetime (90 days unless its register entry sets another, or none), or earlier when the role provider's session ends. Rate-limited per IP, apart from sign-in. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| refresh_token | string | The refresh token last answered. |  |

