# CustomersContacts Service


```http request
GET https://api.revenexx.com/v1/customers/contact_events
```

** A contact event is one entry on a customer's timeline: an activity somebody logged (a call, a visit, a meeting, a note) or a registration decision this app recorded itself. Every entry is keyed by a CONTACT and stamped with the organization derived from that contact, so a company's history is one indexed read rather than a join. What was filed is never edited and nothing is deleted, which is what makes it usable as evidence; only the follow-up half — due date, assignee, done — changes, through PUT /customers/contact_events/{id}. The activity feed, filtered by whichever column the question needs: `contact_id` for one person, `organization_id` for a whole company, `kind` for one type of activity. `kind: "system"` is this app's own registration decision trail (`registration.submitted` / `.approved` / `.rejected`), and no caller may file one of those. Paged with `limit`/`offset`/`order`; newest first is `order=occurred_at.desc`. A SALES USER is answered only the entries of the organizations in their data scope for `revenexx.customers.activities.read`, and the entries of a person whose `owner_id` is their own code: any other entry is absent from a list and its total, and a 404 at its address. A list reaches an owned person's entries outside that scope only by `contact_id=<that person>`; an unfiltered list is narrowed by company. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | Filter to rows whose `id` is exactly this value. Primary key of the timeline entry. |  |
| contact_id | string | Filter to one person's timeline. |  |
| organization_id | string | Filter to one company timeline — the whole history, without fanning out over its people. |  |
| kind | string | Filter by entry kind. One of the tenant's own activity types (GET /customers/contact-event-kinds); 'system' is the registration decision trail and is the one a caller may not file. |  |
| name | string | Filter by event name — registration.submitted | registration.approved | registration.rejected | activity.<kind>. This one IS this app's own vocabulary, not the tenant's. |  |
| subject | string | Filter to rows whose `subject` is exactly this value. One line a person can scan in a timeline. Required for an activity; a decision row carries the app's own wording. |  |
| actor | string | Filter to rows whose `actor` is exactly this value. Who logged the entry — free text as the client supplied it (operator id or email). Null for a row the app wrote itself. |  |
| occurred_at | string | Exact timestamp equality on when it happened — there is no range filter on this API. Use `order=occurred_at.desc` with limit/offset to walk a timeline. |  |
| due_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When a follow-up is due. Null for an entry that is not a follow-up. |  |
| assignee | string | Filter to rows whose `assignee` is exactly this value. Who does the follow-up, as the caller named them. Null when nobody was named. |  |
| done_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When the follow-up was done — set by POST /customers/contact_events/{id}/done or PUT /customers/contact_events/{id}. Null while it is open. |  |
| created_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When the row was written. Together with `occurred_at` this is what tells a late entry from a live one. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. Anything else is refused with 400. |  |


```http request
GET https://api.revenexx.com/v1/customers/contact_events/{id}
```

** A contact event is one entry on a customer's timeline: an activity somebody logged (a call, a visit, a meeting, a note) or a registration decision this app recorded itself. Every entry is keyed by a CONTACT and stamped with the organization derived from that contact, so a company's history is one indexed read rather than a join. What was filed is never edited and nothing is deleted, which is what makes it usable as evidence; only the follow-up half — due date, assignee, done — changes, through PUT /customers/contact_events/{id}. One timeline entry by id. What was filed is what was recorded at the time; the due date, the assignee and the done date are as they stand now. A SALES USER is answered only the entries of the organizations in their data scope for `revenexx.customers.activities.read`, and the entries of a person whose `owner_id` is their own code: any other entry is absent from a list and its total, and a 404 at its address. A list reaches an owned person's entries outside that scope only by `contact_id=<that person>`; an unfiltered list is narrowed by company. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The contact event to read. |  |


```http request
GET https://api.revenexx.com/v1/customers/contacts
```

** A contact is a PERSON, and the unit that logs in: one platform user, one email address, one role held inside its organization. A contact without an organization is a standalone buyer rather than an error, and two people at the same company are two contacts sharing an `organization_id`. The people list, and the read behind an approval queue: `registration_status=pending` is every application waiting for a decision. Every column is a filter — `external_user_id` in particular is how a storefront turns a platform auth id back into a customer — and the page is `limit`/`offset`/`order`. A SALES USER is answered only the contacts of the organizations in their data scope for `revenexx.customers.contacts.read`, and the contacts whose `owner_id` is their own code, with or without a company: any other contact is absent from a list and its total, and a 404 at its address. A list reaches the owned contacts outside that scope only by `owner_id=<own code>`; an unfiltered list is narrowed by company. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | Filter to exactly one person. |  |
| organization_id | string | Filter to one company's people. The company address book. |  |
| email | string | Filter by exact email — the one lookup that is guaranteed to return at most one person, because the address is unique per tenant. |  |
| username | string | Filter to rows whose `username` is exactly this value. What this person types instead of an address, unique within the tenant where it is set. Free text the shop assigns or the buyer chooses — a customer number with a name behind it, a works login, whatever the trade already says. It exists because an address is not something every B2B buyer has, and because a customer number alone names a company rather than a person. |  |
| first_name | string | Filter to rows whose `first_name` is exactly this value. Given name. Optional: an ERP import often has only a mailbox. |  |
| last_name | string | Filter to rows whose `last_name` is exactly this value. Family name. Optional for the same reason. |  |
| phone | string | Filter to rows whose `phone` is exactly this value. Direct number of this person, as somebody typed it — free text, no format is enforced or normalized. E.164 is what an integration should send. |  |
| job_title | string | Filter to rows whose `job_title` is exactly this value. What this person does at the company — free text on purpose, because it is a title and not a grant. The permission ladder is `role`; overloading a job title with authority silently un-grants everyone the day the ledger is enforced. |  |
| salutation | string | Filter to rows whose `salutation` is exactly this value. How this person is addressed — free text as the storefront's form offered it (Herr, Frau, Dr., Mx.), not a code. Mail templates print it as given. |  |
| role | string | Filter by role. One of the tenant's own roles (GET /customers/roles) — a tenant that never edited the ledger has viewer, requester, buyer, approver, admin. |  |
| status | string | Filter by status. |  |
| shop_access | string | Filter to rows whose `shop_access` is exactly this value. Whether this person can buy in the shop, in one word: 'can_order', 'invited' (the invitation went out), 'pending' (an application nobody decided), 'blocked' (access revoked) or 'none' (never invited, or rejected). Derived from `status`, `registration_status` and `invited_at`, never written. |  |
| invited_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When the last shop invitation was sent. Set by POST …/invite and …/reinvite; null while none went out. |  |
| access_blocked_reason | string | Filter to rows whose `access_blocked_reason` is exactly this value. Why this person's shop access was revoked, in the tenant's default language. Set by POST …/revoke-access, cleared by …/restore-access. |  |
| order_approval_mode | string | Filter to rows whose `order_approval_mode` is exactly this value. How far `revenexx.orders.approve` is meant to reach for this person: 'none' (the default), 'limited' (up to `order_approval_limit`) or 'unlimited'. Meaningful only with a role that grants `revenexx.orders.approve`; the grant comes from the role. Recorded for the merchant and for procurement's tiered sign-off; the orders app does not read it — whoever holds revenexx.orders.approve approves or rejects a colleague's order of any amount. |  |
| order_approval_limit | number | Filter to rows whose `order_approval_limit` is exactly this value. Amount ceiling for this person, in the market's currency: with the `revenexx.orders.approve` permission it is the most they are meant to sign off. Set exactly when `order_approval_mode` is 'limited', and then above 0; null otherwise. An amount, never a grant — the grant comes from the role. Recorded for the merchant and for procurement's tiered sign-off; the orders app does not read it — whoever holds revenexx.orders.approve approves or rejects a colleague's order of any amount. |  |
| registration_status | string | Filter by registration state. `pending` IS the approval inbox — there is no second entity for it. |  |
| registration_decided_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When a merchant approved or rejected the application. Null while nobody has decided. |  |
| registration_decided_by | string | Filter to rows whose `registration_decided_by` is exactly this value. Who decided — free text as the deciding client supplied it (an operator id or an email address), not a resolvable user reference. |  |
| registration_reason | string | Filter to rows whose `registration_reason` is exactly this value. Why the application was declined. Always recorded here; whether the APPLICANT is ever told it is the tenant's `registration_reason_disclosed` setting, because that is a legal decision and not a template one. |  |
| locale | string | Filter to rows whose `locale` is exactly this value. The language this person is written to in — BCP 47, and one of the store's configured locales. Null falls back to the store default. |  |
| consent_marketing | boolean | Filter to rows whose `consent_marketing` is exactly this value. Whether this person may be sent marketing email. A MIRROR of the consent app (revenexx/marketing-consents): true while the person holds at least one confirmed email subscription there, written by this app from that app's events and its hourly sweep. What a contact segment for a campaign selects on. False until they say yes. Where the consent app is not installed, an import or an edit may still set it. |  |
| lifecycle_stage | string | Filter to rows whose `lifecycle_stage` is exactly this value. Where this PERSON stands in the marketing and sales funnel — a separate axis from the company's stage and from shop access. One of the tenant's contact lifecycle stages (GET /customers/contact-lifecycle-stages), seeded subscriber, lead, mql, sql, opportunity, customer. Null for a person nobody placed in the funnel. Every change is announced as `contact.lifecycle_changed`. |  |
| lifecycle_changed_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When `lifecycle_stage` last changed. Written by this app. |  |
| lead_source | string | Filter to rows whose `lead_source` is exactly this value. How the person first came: form, campaign, import, trade_fair, newsletter, referral or manual. Null when nobody said. |  |
| lead_source_ref | string | Filter to rows whose `lead_source_ref` is exactly this value. What exactly they came through — a campaign id, `form:{form_id}:{submission_id}`, a fair code. Free text the caller supplied; a campaign counts a lead whose ref is its id. |  |
| owner_id | string | Filter to rows whose `owner_id` is exactly this value. The sales rep who owns this person, as the rep CODE of the sales-reps app. Set by POST /customers/contacts/{contact_id}/handover, a create or an edit; a code the sales-reps app does not know is refused (`unknown_owner`), and where that app cannot be asked the code is taken as given. |  |
| lead_score | integer | Filter to rows whose `lead_score` is exactly this value. A score marketing writes — a whole number from 0, higher is warmer. Null until something scores the person; this app computes nothing. |  |
| consent_marketing_synced_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When the consent mirror last changed `consent_marketing`. Null while the mirror never touched the row. |  |
| is_primary | boolean | Filter to the primary contacts — with `organization_id`, the one person a merchant calls first at that company. |  |
| external_user_id | string | Find the contact behind a platform user id. What a storefront session resolves with when it has an auth id and needs the customer record. |  |
| external_id | string | Filter to rows whose `external_id` is exactly this value. Id of this person in the system the record came from — an ERP contact number, a CRM id. Nullable, because a contact created in the shop has none and never will, and unique per tenant where it is set, which is what lets a repeated import find the row it wrote last time instead of adding a second one. Distinct from `external_user_id`, which points at the platform account: this one points OUT of the platform. |  |
| source_synced_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When this row was last confirmed against its source. What a delta run asks for changes since, and what tells an operator that a feed has gone quiet — a row edited in the Cockpit does not touch it, because it says when the SOURCE was last seen, not when the row changed. Null for a row no source owns. |  |
| deleted_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When this person was moved to the trash, or null while it is live. A person in the trash is left out of every list unless `trashed` asks for it, cannot sign in or be signed in for, and is deleted for good by a second DELETE or by the daily purge. |  |
| deleted_by | string | Filter to rows whose `deleted_by` is exactly this value. Who moved it to the trash, as the platform named them — an email, or `system`. Null while it is live. |  |
| deleted_by_id | string | Filter to rows whose `deleted_by_id` is exactly this value. The platform subject of whoever moved it to the trash. Kept beside the name so the person can be pseudonymised later without losing who acted. Null while it is live, and for the system. |  |
| trash_batch | string | Filter to rows whose `trash_batch` is exactly this value. The trash action this record went with. An organization and the contacts it took along share one; a restore brings back exactly the records that carry it. |  |
| purge_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When the daily purge deletes it for good unless it is restored first: `deleted_at` plus the tenant's trash retention (30 days unless the tenant says otherwise). Null while it is live, and while the tenant has switched the automatic purge off. |  |
| purge_blocked_reason | string | Filter to rows whose `purge_blocked_reason` is exactly this value. Why the purge could not delete it for good — an open order, a quote, a price list another app still holds. Null when nothing stopped it. Cleared by a restore. |  |
| deletion_requested_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When the person closed their own account (POST /customers/my/account/close). They are deleted for good thirty days later at the latest, whatever the trash retention says. Null when the merchant deleted them, and cleared by a restore. Server-owned. |  |
| created_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When this person record was created in this app. |  |
| updated_at | string | Exact timestamp equality — this API has no range filter. To bound a period, sort with `order` and page. When any column of this row last changed. |  |
| trashed | string | Whether the trash is part of the answer. `exclude` (the default) leaves records in the trash out, `only` answers the trash itself, `include` both. A call acting for a buyer is always `exclude`. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. Anything else is refused with 400. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts
```

** A contact is a PERSON, and the unit that logs in: one platform user, one email address, one role held inside its organization. A contact without an organization is a standalone buyer rather than an error, and two people at the same company are two contacts sharing an `organization_id`. Creates the person and their platform login together, so a contact that exists can always sign in. `role` names one of this tenant's own roles and decides what they may do; `registration_status` may only be set to `pending` or `approved` here, because a rejection has to carry a reason and that is the reject route's job. Two rows of this tenant may not share `email`, `external_user_id` (while external_user_id IS NOT NULL), `external_id` (while external_id IS NOT NULL) or `username` (while username IS NOT NULL). A SALES USER creates a person at a company in their data scope for `revenexx.customers.contacts.manage` (another company is a 404), or a lead without a company under `revenexx.customers.leads.manage`: such a person starts at the stage `lead` when none is named, may not be a `customer`, and has no login. A person at a stage short of `customer` is owned by the sales user; another `owner_id` is refused. They may send the person's name, email, username, phone, job title, salutation, role, locale, `is_primary` and the pipeline fields; a registration status, an invitation, the access status, the approval limit, the consent flag, the settings, the metadata and the source keys are refused. No invitation is sent. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| created_at | string | When this person record was created in this app. Accepted on create only from a call naming no acting contact — an operator, an import, an ERP carrying a record over with its original date. A buyer sending it, or any update changing it, is a 400 `server_owned_field`. |  |
| email | string | One of the things this person can sign in with, unique within the tenant where it is set. Changing it changes the platform login with it. It is OPTIONAL: B2B buyers without an address of their own are a routine case, and they sign in by username instead. Two people sharing one address is still not possible — a shared purchasing mailbox is one contact, not several. |  |
| external_id | string | Id of this person in the system the record came from — an ERP contact number, a CRM id. Nullable, because a contact created in the shop has none and never will, and unique per tenant where it is set, which is what lets a repeated import find the row it wrote last time instead of adding a second one. Distinct from `external_user_id`, which points at the platform account: this one points OUT of the platform. Writable, so a record can be adopted or a wrong id corrected — but it is the key a repeated import matches on, so changing it on a row an import owns makes the next run create a second one rather than update this. |  |
| first_name | string | Given name. Optional: an ERP import often has only a mailbox. |  |
| is_primary | boolean | The main contact of its organization — who a merchant calls first. At most one per company is the intent; the tenant's `primary_contact_required` setting decides whether the last one may be demoted or deleted. |  |
| job_title | string | What this person does at the company — free text on purpose, because it is a title and not a grant. The permission ladder is `role`; overloading a job title with authority silently un-grants everyone the day the ledger is enforced. |  |
| last_name | string | Family name. Optional for the same reason. |  |
| locale | string | The language this person is written to in — BCP 47, and one of the store's configured locales. Null falls back to the store default. |  |
| order_approval_limit | number | Amount ceiling for this person, in the market's currency: with the `revenexx.orders.approve` permission it is the most they are meant to sign off. Set exactly when `order_approval_mode` is 'limited', and then above 0; null otherwise. An amount, never a grant — the grant comes from the role. Recorded for the merchant and for procurement's tiered sign-off; the orders app does not read it — whoever holds revenexx.orders.approve approves or rejects a colleague's order of any amount. Required with `order_approval_mode` 'limited' and refused with any other mode (400 `limited_mode_requires_limit` / `limit_requires_limited_mode`). |  |
| order_approval_mode | string | How far `revenexx.orders.approve` is meant to reach for this person: 'none' (the default), 'limited' (up to `order_approval_limit`) or 'unlimited'. Meaningful only with a role that grants `revenexx.orders.approve`; the grant comes from the role. Recorded for the merchant and for procurement's tiered sign-off; the orders app does not read it — whoever holds revenexx.orders.approve approves or rejects a colleague's order of any amount. Default 'none'. Leaving 'limited' without sending `order_approval_limit` clears the amount. |  |
| organization_id | string | The company this person belongs to. NULL is a legitimate state, not a defect: a standalone buyer with no company behind them. Deleting the organization sets this null and keeps the person. Membership is mirrored to the platform team. |  |
| phone | string | Direct number of this person, as somebody typed it — free text, no format is enforced or normalized. E.164 is what an integration should send. |  |
| registration_status | string | Where this person's own application stands: 'approved' (the default, and what an open store creates), 'pending' while a merchant has yet to decide, 'rejected' once they declined. Only the approve/reject routes move it; it is ignored on an ordinary update. On CREATE only, and only to file the contact as an application: 'pending' creates the platform user disabled and routes the contact through approve/reject. |  |
| role | string | The person's role INSIDE its organization, and the only thing permissions are derived from. One of the tenant's own roles (GET /customers/roles); a tenant that never edited the ledger has viewer, requester, buyer, approver, admin. Also the team role on the platform mirror. There is no global role — the same person in two companies is two contacts. A tenant that never edited the ledger has viewer, requester, buyer, approver, admin; a create without a role gets the one flagged as default, and a role the tenant does not keep is a 400. |  |
| salutation | string | How this person is addressed — free text as the storefront's form offered it (Herr, Frau, Dr., Mx.), not a code. Mail templates print it as given. |  |
| status | string | Whether this person may act: 'invited' has been created but has not accepted, 'active' works, 'blocked' cannot log in. A create through the API defaults to 'invited'; a self-registration in an open store lands 'active'. Default 'invited' on create. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/passwords
```

** What `POST /customers/contacts/{contact_id}/password` does, for up to 50 people in one call: a move from another shop, or a list of test logins. Each entry names one person by `contact_id`, `external_id`, `email` or `username` and carries `password` or `password_hash`. Each entry succeeds or fails on its own and the answer says which, in the order sent. Nobody is mailed. Merchant only. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| actor | string | Who set them, for the timeline. |  |
| items | array | One entry per person. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/trash/empty
```

** Deletes every contact in the trash for good, oldest first and at most fifty per call, each checked on its own exactly like a second DELETE. A contact something still blocks stays in the trash and is listed with the reason; the rest go. POST again while `more` is true. An administrator's right, never a buyer's. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{contact_id}/events
```

** This is how a call, a visit, a meeting, an email or a plain note reaches one person's timeline. It writes a contact_events row with kind != 'system' and emits contact_event.created, so an activity travels on the same bus as a registration decision and a timeline is one query rather than a union. organization_id is DERIVED from the contact, never taken from the body — an activity cannot be filed under a company the person does not belong to. A SALES USER needs `revenexx.customers.activities.manage` and reaches only the people, companies and entries of the organizations in their data scope for that key, and the people they own (`owner_id` is their code) with their entries: any other one is a 404, and nothing is written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The person the entry is about. The organization is derived from them. |  |
| actor | string | Who logged it (operator id or email). Free text; this app does not resolve it. |  |
| assignee | string | Who does the follow-up — a name or a sales-rep code, as the caller names them. Free text; this app does not resolve it. |  |
| due_at | string | When the follow-up is due. Makes the entry a follow-up: it is listed under Follow-ups until POST /customers/contact_events/{id}/done. Null or absent: a plain entry. |  |
| kind | string | What happened. 'system' is deliberately NOT accepted — those rows are the registration decision trail and are written by the approve/reject routes. Default 'note'. |  |
| note | string | The long form. Stored inside the event payload as `note`, not as a column of its own. |  |
| occurred_at | string | When it actually happened. Defaults to now — a call logged on Monday about Friday should say Friday. |  |
| subject | string | One line a person can scan in a timeline. Required — an entry nobody can read at a glance is not worth the row. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{contact_id}/identity
```

** Repair the one contact an import leaves unable to sign in. A contact created through this API is mirrored as a platform login in the same call; a contact written straight into the record by a migration or an ERP feed is not, and reads as a customer everywhere while being able to do nothing — no password, no recovery, and "no account found for that address" as the only explanation. This call creates the missing login and links it. It is idempotent: a contact that already has one is answered with it and `created` false, and nothing is touched, so a whole import is healed with one call per contact and is safe to re-run. It takes no password — the person is handed to `POST /customers/auth/recovery` and mints their own. It mirrors the state it finds: a blocked contact, or one whose registration is still pending or rejected, gets its login created DISABLED, so a repair can never hand access to somebody who was refused it. A contact in the trash gets none and is answered 409 `in_trash`, with the address that restores it. And it delivers nothing at all — telling the person is what the invitation is for. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The person whose login is missing. |  |
| created_by | string | Who ordered the repair, for the timeline entry. An automated sweep names itself here. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{contact_id}/invite
```

** Tell somebody they were added to a company. A deliberate act rather than a side effect of creating the contact: a merchant entering a colleague from a business card is not always ready to mail them, and "added" and "told" are different decisions. No secret travels — the platform team membership is confirmed as it is created, so there is nothing to accept; the message says "you are in, here is the way in". Unlike the auth mails, a failure here IS a failure: the identity service sends nothing for this occasion, so this is the only message the person gets. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The person being told. They are already a member — this only sends the message. |  |
| invited_by | string | Who did the inviting, as the recipient should read it. Absent, the company name is used — "Beispiel GmbH invited you" reads better than the name of somebody they have never heard of. Ignored on a buyer's call: the mail then names the buyer, because a name in the shop's own mail is a claim the shop makes. |  |
| url | string | Where the invitation points — the storefront sign-in, normally. There is no token in it: the person is already a member and only has to sign in. Absent, the shop's first link origin is used, and `invited_at` is stamped either way. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{contact_id}/password
```

** For a person a mailed reset does not reach: a login by customer number without an address, a shop whose mail is not switched on yet, a move from another shop. A person without a login gets one first. `password` sets or replaces the password and ends every session of the login. `password_hash` takes over a bcrypt hash: only for a login that has no password, so an import run twice never brings back a password its owner changed since. The state is mirrored: a blocked person can sign in with it once they are let in again. The password is never answered or written on the timeline; the timeline says who set it and when. Nobody is mailed unless `notify` is true, and that mail does not carry the password. Merchant only. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The person whose password is set. |  |
| actor | string | Who set it, for the timeline. A signed-in operator is named by the platform instead. |  |
| notify | boolean | Mail the person that their password was changed. Only a person with an email address. |  |
| password | string | The new password, 8 to 256 characters. Exactly one of `password` and `password_hash`. |  |
| password_hash | string | A bcrypt hash from the shop the person comes from (`$2y$`, `$2a$` or `$2b$`). Taken only for a login that has no password yet. |  |


```http request
GET https://api.revenexx.com/v1/customers/contacts/{contact_id}/permissions
```

** Computed from contacts.role on every call — the grants are never persisted, so this always reflects the role the contact holds right now. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The person whose grants are being read. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{contact_id}/registration/approve
```

** Only reachable for a contact whose registration_status is 'pending' or 'rejected' (approving a rejection reinstates it). Enables the platform user FIRST — the password the applicant chose at submit time works immediately, no new credential is issued — then sets registration_status='approved' and status='active', and un-blocks the organization this registration itself founded. Approving an already-approved registration is a no-op that emits nothing, so a retry is safe. Writes a contact_events row named 'registration.approved'. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The applicant. It is the CONTACT that is approved — the organization it founded is unblocked with it. |  |
| decided_by | string | Who approved it — recorded on the contact and carried in the event. Free text (operator id or email). An operator the gateway authenticated is recorded as themselves instead, so the Cockpit sends none. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{contact_id}/registration/reject
```

** Only reachable from 'pending'. Sets registration_status='rejected' and status='blocked', keeps the platform user in place but disabled — the email must not fall free for a silent second identity, and the merchant keeps the record. Delete the contact to remove both. 'reason' is mandatory and is stored on the contact plus carried in the event payload, so the applicant can be told why. Rejecting an already-rejected registration is a no-op. Writes a contact_events row named 'registration.rejected'. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The applicant being declined. |  |
| decided_by | string | Who rejected it — recorded on the contact and carried in the event. An operator the gateway authenticated is recorded as themselves instead. |  |
| reason | string | Why the application was declined. Always stored on the contact. It only reaches the APPLICANT when the tenant's registration_reason_disclosed setting is on — the event payload then carries it, and so does the 403 the login answers. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{contact_id}/reinvite
```

** For somebody who has not taken the first invitation up: the same mail again, and `invited_at` moves. Only while the shop access says 'invited'. Without a `url` the shop's first link origin is where it points. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The person whose invitation is sent again. |  |
| url | string | Where the invitation points. The first link origin when absent. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{contact_id}/restore-access
```

** The status returns to 'active', the reason is cleared, and the login is switched on again — unless the person is an application nobody decided, whose login stays off until approval. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The person whose access comes back. |  |
| actor | string | Who gave it back. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{contact_id}/revoke-access
```

** The login is switched off, the status becomes 'blocked' with the reason, and `contact.blocked` is published — the same as an edit to 'blocked', with the reason on the record and on the timeline. The record, the role and the history stay. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| contact_id | string | **Required** The person whose access is revoked. |  |
| actor | string | Who revoked it. |  |
| note | string | What happened, in the merchant's own words. Stored on the timeline entry. |  |
| reason | string | Why the access is revoked. Stored as its words in the tenant's default language. |  |


```http request
DELETE https://api.revenexx.com/v1/customers/contacts/{id}
```

** A contact is a PERSON, and the unit that logs in: one platform user, one email address, one role held inside its organization. A contact without an organization is a standalone buyer rather than an error, and two people at the same company are two contacts sharing an `organization_id`. The first DELETE moves the contact to the trash: it keeps everything that points at it, leaves every list, and can no longer sign in or be signed in for. The person's platform login is switched off and every session ended, but kept — so a restore needs no new invitation. A second DELETE on a contact already in the trash deletes it for good, with its platform user — refused while another app still holds an open order, quote, purchase request or approval, an enabled punchout account, a punchout account naming the person as its fallback contact, a customer price list, an active cost centre or a personal voucher. An app that does not answer blocks too. The daily purge runs the same delete once the tenant's trash retention has run out. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The contact to delete. |  |


```http request
GET https://api.revenexx.com/v1/customers/contacts/{id}
```

** A contact is a PERSON, and the unit that logs in: one platform user, one email address, one role held inside its organization. A contact without an organization is a standalone buyer rather than an error, and two people at the same company are two contacts sharing an `organization_id`. One person by id. What they are ALLOWED to do is not in here: permissions are derived from `role` at read time and answered by `GET /customers/contacts/{contact_id}/permissions`. A SALES USER is answered only the contacts of the organizations in their data scope for `revenexx.customers.contacts.read`, and the contacts whose `owner_id` is their own code, with or without a company: any other contact is absent from a list and its total, and a 404 at its address. A list reaches the owned contacts outside that scope only by `owner_id=<own code>`; an unfiltered list is narrowed by company. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The contact to read. |  |


```http request
PUT https://api.revenexx.com/v1/customers/contacts/{id}
```

** A contact is a PERSON, and the unit that logs in: one platform user, one email address, one role held inside its organization. A contact without an organization is a standalone buyer rather than an error, and two people at the same company are two contacts sharing an `organization_id`. A partial update — send only what changes. `external_user_id` and every `registration_*` column are ignored: the link to platform auth is mirror-managed, and registration state is only ever moved by the approve and reject routes, which record why. Two rows of this tenant may not share `email`, `external_user_id` (while external_user_id IS NOT NULL), `external_id` (while external_id IS NOT NULL) or `username` (while username IS NOT NULL). A SALES USER reaches only the people of the organizations in their data scope for `revenexx.customers.contacts.manage`, and the people they own (`owner_id` is their code): any other person is a 404. Without that key the edit is a 403 `permission_missing`, and nothing is written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The contact to update. |  |
| email | string | One of the things this person can sign in with, unique within the tenant where it is set. Changing it changes the platform login with it. It is OPTIONAL: B2B buyers without an address of their own are a routine case, and they sign in by username instead. Two people sharing one address is still not possible — a shared purchasing mailbox is one contact, not several. |  |
| external_id | string | Id of this person in the system the record came from — an ERP contact number, a CRM id. Nullable, because a contact created in the shop has none and never will, and unique per tenant where it is set, which is what lets a repeated import find the row it wrote last time instead of adding a second one. Distinct from `external_user_id`, which points at the platform account: this one points OUT of the platform. Writable, so a record can be adopted or a wrong id corrected — but it is the key a repeated import matches on, so changing it on a row an import owns makes the next run create a second one rather than update this. |  |
| first_name | string | Given name. Optional: an ERP import often has only a mailbox. |  |
| is_primary | boolean | The main contact of its organization — who a merchant calls first. At most one per company is the intent; the tenant's `primary_contact_required` setting decides whether the last one may be demoted or deleted. |  |
| job_title | string | What this person does at the company — free text on purpose, because it is a title and not a grant. The permission ladder is `role`; overloading a job title with authority silently un-grants everyone the day the ledger is enforced. |  |
| last_name | string | Family name. Optional for the same reason. |  |
| locale | string | The language this person is written to in — BCP 47, and one of the store's configured locales. Null falls back to the store default. |  |
| order_approval_limit | number | Amount ceiling for this person, in the market's currency: with the `revenexx.orders.approve` permission it is the most they are meant to sign off. Set exactly when `order_approval_mode` is 'limited', and then above 0; null otherwise. An amount, never a grant — the grant comes from the role. Recorded for the merchant and for procurement's tiered sign-off; the orders app does not read it — whoever holds revenexx.orders.approve approves or rejects a colleague's order of any amount. Required with `order_approval_mode` 'limited' and refused with any other mode (400 `limited_mode_requires_limit` / `limit_requires_limited_mode`). |  |
| order_approval_mode | string | How far `revenexx.orders.approve` is meant to reach for this person: 'none' (the default), 'limited' (up to `order_approval_limit`) or 'unlimited'. Meaningful only with a role that grants `revenexx.orders.approve`; the grant comes from the role. Recorded for the merchant and for procurement's tiered sign-off; the orders app does not read it — whoever holds revenexx.orders.approve approves or rejects a colleague's order of any amount. Default 'none'. Leaving 'limited' without sending `order_approval_limit` clears the amount. |  |
| organization_id | string | The company this person belongs to. NULL is a legitimate state, not a defect: a standalone buyer with no company behind them. Deleting the organization sets this null and keeps the person. Membership is mirrored to the platform team. |  |
| phone | string | Direct number of this person, as somebody typed it — free text, no format is enforced or normalized. E.164 is what an integration should send. |  |
| role | string | The person's role INSIDE its organization, and the only thing permissions are derived from. One of the tenant's own roles (GET /customers/roles); a tenant that never edited the ledger has viewer, requester, buyer, approver, admin. Also the team role on the platform mirror. There is no global role — the same person in two companies is two contacts. A tenant that never edited the ledger has viewer, requester, buyer, approver, admin; a create without a role gets the one flagged as default, and a role the tenant does not keep is a 400. |  |
| salutation | string | How this person is addressed — free text as the storefront's form offered it (Herr, Frau, Dr., Mx.), not a code. Mail templates print it as given. |  |
| status | string | Whether this person may act: 'invited' has been created but has not accepted, 'active' works, 'blocked' cannot log in. A create through the API defaults to 'invited'; a self-registration in an open store lands 'active'. Default 'invited' on create. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{id}/erase
```

** „Personendaten löschen“ — a person's erasure request under Art. 17 GDPR. It skips the trash: the contact is deleted for good right away, in the trash or not, with its platform user, its addresses and its timeline. The same checks as a final delete apply, because an open order keeps its buyer until it is closed (Art. 17(3)(b)); documents already issued keep their own snapshot in the apps that hold them. Pseudonymising the person in the record history is not done by this call yet — `history_pseudonymised` says so. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The person to erase. |  |


```http request
POST https://api.revenexx.com/v1/customers/contacts/{id}/restore
```

** Brings a contact back from the trash and switches its login back on unless the record itself says no (blocked, or an undecided registration). Refused while its organization is in the trash: restoring the organization brings back the contacts that went with it. Needs the same right as the delete. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The contact to restore. |  |


```http request
POST https://api.revenexx.com/v1/customers/my/account/close
```

** The buyer leaves. They are signed out everywhere, cannot sign in any more and are gone from every list at once; what is stored about them is deleted for good when the tenant's trash retention runs out, thirty days later at the latest. Until then the merchant can restore the person. Their company, its orders and its documents stay. The call names nobody: it closes the account of the buyer the session belongs to. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| confirm | boolean | Must be `true`: the buyer was told what happens and agreed. |  |


```http request
GET https://api.revenexx.com/v1/customers/my/preferences
```

** The order preferences of the buyer the session belongs to: whether every order needs a reference, what happens to missing stock, the default order list, Quick Checkout, how the listing looks and which mails they want. Personal, not the company's: a colleague keeps their own. A buyer who never saved any is answered an empty object, and the storefront applies its own defaults. **


```http request
PUT https://api.revenexx.com/v1/customers/my/preferences
```

** Replaces the whole set: a key left out is a preference the buyer no longer holds. Stored on the buyer's own contact, so the same preferences are there on every device they sign in on. Checked against the declared shape before anything is written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| preferences | object | The buyer's own order preferences. Every key is optional: a key left out is one the buyer never chose, and the storefront applies its own default. |  |


```http request
POST https://api.revenexx.com/v1/customers/organizations/{organization_id}/events
```

** Same row as the contact route, reached from the organization. With 'contact_id' the entry is filed under that person, who must belong to THIS organization — the picker offering the contacts is not filtered, so the membership check here is what stops a call with one company being filed under someone else's person. Without 'contact_id' the entry is on the company alone and names no person: a message to a whole company, for instance (7.1.0). A SALES USER needs `revenexx.customers.activities.manage` and reaches only the people, companies and entries of the organizations in their data scope for that key, and the people they own (`owner_id` is their code) with their entries: any other one is a 404, and nothing is written. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| organization_id | string | **Required** The company the entry is filed under. A `contact_id` in the body has to belong to it. |  |
| actor | string | Who logged it (operator id or email). Free text; this app does not resolve it. |  |
| assignee | string | Who does the follow-up — a name or a sales-rep code, as the caller names them. Free text; this app does not resolve it. |  |
| contact_id | string | The person dealt with. Must be a contact of this organization. Absent or null: an entry on the company alone. |  |
| due_at | string | When the follow-up is due. Makes the entry a follow-up: it is listed under Follow-ups until POST /customers/contact_events/{id}/done. Null or absent: a plain entry. |  |
| kind | string | What happened. 'system' is deliberately NOT accepted — those rows are the registration decision trail and are written by the approve/reject routes. Default 'note'. |  |
| note | string | The long form. Stored inside the event payload as `note`, not as a column of its own. |  |
| occurred_at | string | When it actually happened. Defaults to now — a call logged on Monday about Friday should say Friday. |  |
| subject | string | One line a person can scan in a timeline. Required — an entry nobody can read at a glance is not worth the row. |  |

