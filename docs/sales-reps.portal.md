# SalesRepsPortal Service


```http request
POST https://api.revenexx.com/v1/sales-reps/acting/{id}/end
```

** Called by the shop's server when a handed-over buyer session ends — the buyer signed out, or the session ran out. The id is the `acting` value the shop received on the sign-in link. Only the buyer the entry names may end it; ending one already closed answers it unchanged. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The entry, as the sign-in link carried it in `acting`. |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/my/acting/leave
```

** Leave the buyer's shop: every open entry of the signed-in rep is closed with this moment as its end. An entry already closed is left as it is, so a second call answers an empty list. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
GET https://api.revenexx.com/v1/sales-reps/my/colleagues
```

** Name, team and photo of the sales users a surface names by code — the team view, the field service of the day, a customer's responsible rep, who asked for a release. Only working sales users are answered, in the order asked; a code naming nobody, or somebody who left, is absent. The signed-in rep's own code is allowed. Read by code only, at most 50 at a time: a lookup of people the surface already knows, never a list of everybody. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| code | string | **Required** One rep code, or up to 50 separated by commas. |  |


```http request
GET https://api.revenexx.com/v1/sales-reps/my/customers
```

** Every customer in the signed-in sales user's reach for `revenexx.customers.organizations.read` (the narrowest scope of their roles when they do not hold it): with `own` the customers they carry, in the order the coverage was recorded; with `team` the customers every member of their team carries (only their own without a team); with `all` every customer, as the customers app lists them. Each item says whether the person carries it themselves, the role they have there, whether they are the responsible rep, and who the customer is as the customers app answers it. A customer out of reach is absent rather than refused. `scope` says which reach this page was read with. Paged 50 at a time at most. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default and maximum 50). A larger value is clamped. |  |
| offset | integer | Row offset (default 0). |  |


```http request
GET https://api.revenexx.com/v1/sales-reps/my/customers/{organization_id}/contacts
```

** The contacts of one customer in the sales user's reach for `revenexx.customers.contacts.read`, as the customers app answers them — the list a sales user picks whom to act as from. A customer out of reach is a 404, whether it exists or not. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| organization_id | string | **Required** The customer, as the customers app knows the organization. It has to be one the signed-in rep carries. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset (default 0). |  |


```http request
POST https://api.revenexx.com/v1/sales-reps/my/customers/{organization_id}/contacts/{contact_id}/act
```

** Hand the signed-in rep a buyer session for one person of a customer they carry, and answer the shop address that opens it. In this order: one of the sales user's roles has to grant `revenexx.sales_reps.act_for_buyer`, the customer has to be within that key's reach (the customers they carry, their team's, or all), and the person has to belong to it; then the log entry is recorded (rep, customer, person, start, reason), and only then is the buyer session minted through the customers app's hand-off — so a session nobody can attribute never exists. A refused mint closes the entry at once. One handover per rep is open at a time: a new one ends the one before. The answer's `url` is the sign-in link page of the storefront serving the buyer's market (the tenant's storefronts in Experience Studio, at the page their theme declares; the setting `act_link_url` overrides it) carrying the sign-in secret, the landing the tenant chose (`act_landing`: `home` or `quick_order`), the entry's id as `acting`, and the market, locale and currency matching the buyer's language and country. With `tour` the shop starts that tour of the help app: it is checked as the buyer before anything is recorded, and the link carries `tour` and `tour_counts` (`0` or `1`). ⚠ `url` is a credential for one hour and one use: hand it to the rep's browser, never log it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| organization_id | string | **Required** The customer, as the customers app knows the organization. It has to be one the signed-in rep carries. |  |
| contact_id | string | **Required** The person to act as. It has to belong to the customer in the path. |  |
| reason | string | Why the rep acts for this buyer, recorded in the log. |  |
| tour | string | The key of a tour of the help app to start in the shop. It has to be one this buyer can see. Left out or null, the handover starts none and the help app is not asked. |  |
| tour_counts | boolean | Whether the tour counts as the buyer's own progress. Off by default: the rep is showing it. Without `tour` it has no effect. |  |


```http request
DELETE https://api.revenexx.com/v1/sales-reps/my/photo
```

** The signed-in rep removes their own photo; every surface shows the initials again. The file is removed first and the rep's record cleared after, so a removal the media storage did not confirm is a 502 and the photo stays. Removing a photo nobody has answers the same, without error. A browser or the edge may still show a removed picture from its cache for up to an hour; the path is never answered again. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
PUT https://api.revenexx.com/v1/sales-reps/my/photo
```

** The signed-in rep's own photo, from the profile of the rep portal or the Sales Companion. Shown inside the merchant's sales team and to the buyers of the customers the rep carries. The file is stored as a public image of the merchant in the platform's media storage, under a name of this app's choosing that carries no part of the rep's code or name, tagged `sales-reps` and `sales-user-photo`. It is answered as a path under `/cdn/` on the merchant's own domain, never as a storage address. A new photo replaces the old one: the new file is stored first, the rep then points at it — only if their photo did not change meanwhile, else 409 `photo_changed` and the new file is removed again — and the old file is removed last. When the media storage refuses that last removal, the new photo stands and the old file stays in the merchant's media library. The rep's record changes, so the ordinary `rep.updated` event goes out. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| content | string | The image bytes, base64-encoded. A `data:image/…;base64,` prefix is accepted and ignored: the type is read from the bytes, never from a declared one. |  |


```http request
GET https://api.revenexx.com/v1/sales-reps/my/profile
```

** What the signed-in rep's profile page and header show of the rep: the name, the photo, and whether buyers are shown the address and the phone number. The same shape PUT /sales-reps/my/profile answers. **


```http request
PUT https://api.revenexx.com/v1/sales-reps/my/profile
```

** The rep's own choice of whether the buyers they carry see their address and their phone number. Only these two flags; anything else in the body is refused. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| shows_email | boolean | Whether a buyer of a customer this rep carries is shown the rep's `email` (GET /sales-reps/my/reps). False by default: the address is the rep's own to publish, so a rep or an operator switches it on. The name is always shown. |  |
| shows_phone | boolean | Whether a buyer of a customer this rep carries is shown the rep's `phone` (GET /sales-reps/my/reps). False by default, for the same reason as `shows_email`. |  |


```http request
GET https://api.revenexx.com/v1/sales-reps/my/reps
```

** Who looks after the buyer's company: every active rep carrying it, the responsible one first, each with their name, their photo as a path on the merchant's own domain (`photo_path`, null without one), and only the contact details the rep chose to show. A buyer with no company, or a company nobody carries, gets an empty list. **


```http request
POST https://api.revenexx.com/v1/sales-reps/principal/resolve
```

** The capability the API gateway calls to turn `X-Revenexx-Principal: rep:<code>` into the caller it forwards (this app is the role provider for subject `sales_user`). Sent `{rep_code}`, it answers the person in the shape every role provider answers (ADR-0148 §22): `active` is true only for a sales user the merchant has not deactivated, and the gateway refuses an inactive one before any app runs. `permissions` is the union of the keys of the person's active roles; `roles` names those roles; `scope` maps each key to how far it reaches (`own`, `team`, `all` — the widest among the roles granting it), with `default` the narrowest of the person's roles and `team` their team code; `limits` holds each limit at the highest value a role states. The gateway asks on every call (30 seconds cached), so a change takes effect within half a minute. An inactive sales user holds nothing. The code is composed (Unicode NFC) before it is compared, as the stored code is. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| rep_code | string | The code the rep portal asserted. |  |

