# Settings Service


```http request
GET https://api.revenexx.com/v1/settings/apps/{app}
```

** The tenant's effective settings for the app — the declared schema's defaults merged with stored tenant/market values. Sensitive settings are masked (listed in `masked`, omitted from `settings`). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| app | string | **Required** App name, e.g. `pages`. |  |
| market | string | Resolve market-scoped settings for this market code; falls back to the tenant value. |  |


```http request
GET https://api.revenexx.com/v1/settings/portals
```

** The domains the tenant bound to a Sales Portal theme in Experience Studio, with the pages a sign-in, new-password and invitation link on each opens. A sales rep's mailed links point at these. Never among the storefronts. **


```http request
GET https://api.revenexx.com/v1/settings/storefronts
```

** The shops the tenant runs: its active web domains in Experience Studio, with the market each is bound to and the page a sign-in link on it lands on. Sign-in and account links point at these. **


```http request
GET https://api.revenexx.com/v1/settings/team
```

** The people who sign in to the tenant's Cockpit, for an app that offers one of them — as the person responsible for a task, say. Read by an app only: the request carries the platform's app context, and the app's installation must hold `identity: team` with read access, consented to by the tenant; otherwise the answer is 403 `identity_team_not_granted`. Each member's e-mail address takes the separate grant `identity: team_email`. **

