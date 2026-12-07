# SalesRepsSignIn Service


```http request
PUT https://api.revenexx.com/v1/sales-reps/auth/invitation
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. The invitation's link proves the mailbox; the password chosen here is the login's from now on. Signs nobody in — the rep signs in afterwards. In a tenant that switched password sign-in off, no password is taken and the rep signs in with a link or a code. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| password | string | The new password, 8 to 256 characters. For a login the rep shares with a shop buyer of this tenant it is the one password of both. Required while password sign-in is offered, refused while it is not. |  |
| secret | string | `secret` from the invitation link's query. Single use. |  |
| user_id | string | `userId` from the invitation link's query. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/auth/login
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. The identity service checks the password; a wrong one, an address nobody holds, a blocked login and a login with no active rep — a shop buyer's, a deactivated rep's — all get the same 401. With the tenant's second factor on, the code is mailed here and the answer is `mfa_required: true` with a session `me` refuses until the code is confirmed. Where the tenant allows only the authenticator and the rep has none, the mailed code opens a sign-in for the authenticator's setup only, which the answer says with `authenticator_setup_required: true`; an app is refused with 403 instead and nothing is mailed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| email | string | The address the rep signs in with. Compared as the identity service holds it: trimmed and in lower case. |  |
| password | string | The rep's password. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/auth/logout
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. Deletes the session. A session already gone counts as logged out. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| session_id | string | The session id, as the sign-in answered it. |  |
| user_id | string | The platform user of the session, as the sign-in answered it. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/auth/magic-link
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. Mails a link valid for an hour, usable once, to an address that belongs to an active rep's login; every other address gets the same answer and no mail. It never creates a login. A login holds one live link or code: a new one voids the one before it; it no longer touches an open invitation or new-password link. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| email | string | The address to send the link to. Compared as the identity service holds it: trimmed and in lower case. |  |
| url | string | Where the mailed link points: a page of the rep portal, which receives `userId`, `secret` and `expire` on its query. It has to sit on one of the tenant's allowed link origins (this app's settings); left out, the first of them is used. |  |


```http request
PUT https://api.revenexx.com/v1/sales-reps/auth/magic-link
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. Redeems the link once. The link proves the mailbox, so it satisfies the second factor too. Where the tenant allows only the authenticator (`mfa_methods: ["totp"]`), the mailbox completes nothing: a rep with an authenticator is answered `mfa_required: true` and owes its code or the phone, and a rep without one gets a sign-in for the authenticator's setup only (`authenticator_setup_required: true`, no `rep`; an app is refused with 403). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| secret | string | `secret` from the sign-in link's query. Single use. |  |
| user_id | string | `userId` from the sign-in link's query. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/auth/me
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. Asked by the portal's server on every request, so deactivating a rep, blocking their login and the tenant's maximum session age take effect on the next one. Answers the rep's own record and nothing about any other rep. It is not a resolver the gateway calls, and nothing outside this app is narrowed by it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| session_id | string | The session id, as the sign-in answered it. |  |
| user_id | string | The platform user of the session, as the sign-in answered it. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/auth/mfa/challenge
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. With `factor: email` (the default) a code is mailed for the half-finished sign-in — again, or for the first time where the sign-in mailed none because the rep has an authenticator. With `factor: totp` nothing is mailed: the challenge names what the authenticator's code answers. Needs that sign-in's session secret. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| factor | string | `email` (the default): mail a code. `totp`: the code comes from the rep's authenticator. |  |
| session_secret | string | `session.secret` from the password sign-in's answer. It is the proof the challenge asks for: the user is read from this session, never taken from the body. |  |


```http request
PUT https://api.revenexx.com/v1/sales-reps/auth/mfa/challenge
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. Completes the sign-in the password started: from here `me` accepts the session. Does not answer the secret again — the portal's server already holds it. Where the tenant allows only the authenticator and the rep has none, the mailed code completes a sign-in for the authenticator's setup only: `authenticator_setup_required: true` and no `rep` (an app is refused with 403 and the sign-in ended). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| challenge_id | string | The challenge from the sign-in, or from the request for a new code. |  |
| code | string | The code from the mail, or the authenticator's code for a `totp` challenge. Spaces in it do not matter. |  |
| session_secret | string | `session.secret` from the password sign-in's answer. It is the proof the challenge asks for: the user is read from this session, never taken from the body. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/auth/otp
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. Mails a code valid for fifteen minutes — six digits, or six characters from 0-9 and a-f where the tenant's `otp_code_format` setting says `alphanumeric` or while the identity service has not confirmed the limits that make six digits safe — to an address that belongs to an active rep's login — for a mailbox on another device, or an app shell a link will not open in. Every other address gets the same answer and no mail. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| email | string | The address to send the code to. Compared as the identity service holds it: trimmed and in lower case. |  |


```http request
PUT https://api.revenexx.com/v1/sales-reps/auth/otp
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. Redeemed with the address the code went to, because the request never answered an id. Usable once; satisfies the second factor. A code takes five wrong tries; after them it is void, even when right, until a new one is asked for. Ten wrong tries of a login's codes within an hour have every code of the login refused until the hour has passed; a sign-in link still works. A login holds one live link or code: asking for a new one voids the one before it. A void code is refused in the same words as a wrong one. Where the tenant allows only the authenticator (`mfa_methods: ["totp"]`), the mailbox completes nothing: a rep with an authenticator is answered `mfa_required: true` and owes its code or the phone, and a rep without one gets a sign-in for the authenticator's setup only (`authenticator_setup_required: true`, no `rep`; an app is refused with 403). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| code | string | The code from the mail. Spaces and the case of its letters do not matter, and a code mailed before the tenant changed its code format still works until it expires. |  |
| email | string | The address the code was sent to. Compared as the identity service holds it: trimmed and in lower case. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/auth/recovery
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. Mails a link valid for an hour to an address that belongs to an active rep's login; every other address gets the same answer and no mail. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| email | string | The address to send the link to. Compared as the identity service holds it: trimmed and in lower case. |  |
| url | string | Where the mailed link points: a page of the rep portal, which receives `userId`, `secret` and `expire` on its query. It has to sit on one of the tenant's allowed link origins (this app's settings); left out, the first of them is used. |  |


```http request
PUT https://api.revenexx.com/v1/sales-reps/auth/recovery
```

** The rep portal's server calls this with the tenant API key; a rep is a platform user of this tenant, and every sign-in asks for an ACTIVE rep linked to the login. Redeems the link once and sets the password. Signs nobody in: the rep signs in with the new password afterwards. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| password | string | The new password, 8 to 256 characters. For a login the rep shares with a shop buyer of this tenant it is the one password of both. |  |
| secret | string | `secret` from the recovery link's query. Single use. |  |
| user_id | string | `userId` from the recovery link's query. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/reps/{id}/identity
```

** The repair for reps an import wrote without a login: the same linking as the invitation, and no mail at all. Idempotent — a rep who has their login is answered 200 with `kept` and nothing is touched. Telling the rep is the invitation's job. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The rep to give a login. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/reps/{id}/invite
```

** The one call that tells a rep anything: creating or importing a rep mails nobody. It links the platform user that already holds the rep's address, or creates one, then mails a link valid for seven days to the page that sets the password (PUT /sales-reps/auth/invitation). Repeatable; each call mails a new link. A mail that did not go out is a 502 — the login stays linked, and the call can simply be repeated. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The rep to invite. |  |
| inviter | string | Who the mail says invited them. Defaults to `team`. |  |
| team | string | What the mail says they were invited into. Defaults to the host of `url`. |  |
| url | string | Where the mailed link points: a page of the rep portal, which receives `userId`, `secret` and `expire` on its query. It has to sit on one of the tenant's allowed link origins (this app's settings); left out, the first of them is used. |  |

