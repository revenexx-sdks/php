# MarketingConsentsSubscriptions Service


```http request
POST https://api.revenexx.com/v1/marketing-consents/confirm/{token}
```

** The double opt-in click, called by the storefront's confirmation page. Turns the pending subscription confirmed on the consent_doi basis and writes the proof with the person's IP and browser. A second click answers the same without writing anything. An expired link lapses the sign-up. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| token | string | **Required** The token from the confirmation message. |  |
| ip | string | The person's IP address. |  |
| page_url | string | The confirmation page. |  |
| user_agent | string | The person's browser. |  |


```http request
POST https://api.revenexx.com/v1/marketing-consents/contacts/link/run
```

** Every subscription without a contact whose address exactly one customers contact holds gets that contact — the backfill for consents that came in before their contact existed. An address no contact or several contacts hold is left for a person ("Ohne Kontakt"); no contact is ever created. Idempotent; the hourly `sweep-events` schedule runs the same pass. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/marketing-consents/eligibility
```

** The one call `mailings` and `journeys` make before every batch, and the messaging service before every marketing push to a person. Per recipient: allowed or not, with the legal basis or the reason. Only a confirmed subscription allows; `contract` never does; `existing_customer` only on a type that allows it; an erased address answers `erased`. At most 500 recipients per call. The sequencer's suppression stays the last refusal at send time. On `channel: push` a recipient is the person `contact:<id>` (or `contact_id`), the type is optional — without one, any active type offered by push whose consent allows answers yes, and the item names it — and while the tenant has marketing by push switched off every recipient is refused for `push_channel_disabled`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| channel | string | Defaults to email. |  |
| recipients | array | Up to 500 recipients. |  |
| subscription_type | string | The code of the type the send is under. Required except on push. |  |


```http request
GET https://api.revenexx.com/v1/marketing-consents/overview
```

** "Marketing einrichten": the four steps before the first advertising mail — a Verteiler on email, its published consent text, sender and postal address for the mail footer (read from mailings' settings), and consent asked in the shop or a form (done once a sign-up came from there) — each done, open or unknown. With the figures of email subscriptions: how many may receive advertising, new and withdrawn in 30 days, awaiting confirmation, without a contact, and where consents come from (every confirmed email consent counted per source, its share of those who may receive advertising). Labels follow `lang` or Accept-Language (de unless en). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| lang | string | Language of the panel rows; Accept-Language otherwise. |  |


```http request
POST https://api.revenexx.com/v1/marketing-consents/preferences/links
```

** One stable personal link per address and channel, for the mandatory footer of every marketing message. The same address gets the same token every time. At most 500 per call. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| channel | string | Defaults to email. |  |
| recipients | array | Up to 500. |  |


```http request
GET https://api.revenexx.com/v1/marketing-consents/preferences/{token}
```

** Behind a personal link: every active type the channel offers, where the address stands on each, and the wording to show. The storefront renders the page. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| token | string | **Required** The personal token. |  |
| locale | string | The language for labels and wording (default de). |  |


```http request
POST https://api.revenexx.com/v1/marketing-consents/preferences/{token}
```

** Per type: `subscribed: false` withdraws at once (source preference_centre, pushed to the sequencer); `subscribed: true` signs up — with a confirmation first when the type requires double opt-in. `unsubscribe_all: true` withdraws every type of the channel. Answers the page as it now stands, with what changed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| token | string | **Required** The personal token. |  |
| choices | array | The choices. |  |
| ip | string | The person's IP address. |  |
| locale | string | The language of the page. |  |
| unsubscribe_all | boolean | Withdraw every type of the channel. |  |
| user_agent | string | The person's browser. |  |


```http request
GET https://api.revenexx.com/v1/marketing-consents/push-consent
```

** For the shop's and the app's push toggles: every active type offered by push, where the signed-in buyer stands on each, the wording to show, and whether the tenant has the channel switched on. The buyer is the contact the gateway named; nobody reads another buyer's push consent here. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| locale | string | The language for labels and wording (default de). |  |


```http request
POST https://api.revenexx.com/v1/marketing-consents/push-consent
```

** Per type: `subscribed: true` gives the buyer's consent to marketing by push, confirmed at once on `consent_single` with the proof (source storefront, the wording version, IP and browser when sent); `subscribed: false` withdraws at once. `unsubscribe_all: true` withdraws every push consent. Consent for push is kept apart from e-mail, SMS and WhatsApp. While the tenant has marketing by push switched off, a yes is refused and a no still works: a no in the same request is applied, and the yes is answered as `refused` with reason `push_channel_disabled`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| choices | array | The choices. |  |
| ip | string | The buyer's IP address, as the shop or app saw it. |  |
| locale | string | The language of the screen. |  |
| unsubscribe_all | boolean | Withdraw every push consent. |  |
| user_agent | string | The buyer's browser or app. |  |


```http request
GET https://api.revenexx.com/v1/marketing-consents/subscriptions
```

** Every subscription. Filter by `subscription_type_id`, `state`, `channel`, `contact_id`, `address`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | Filter to rows whose `id` is exactly this value. The row's own id, generated by the database. A caller never sends one; it reads one back and puts it in the path of later calls. |  |
| contact_id | string | Filter to rows whose `contact_id` is exactly this value. The `customers` contact holding the address. Null until one exists — a sign-up creates one at lifecycle stage `subscriber` — and after an erasure. |  |
| channel | string | Filter to rows whose `channel` is exactly this value. How the address is reached: email, sms or whatsapp. |  |
| address | string | Filter to rows whose `address` is exactly this value. The address: a lower-cased email or an E.164 phone number. Null after an erasure. |  |
| address_hash | string | Filter to rows whose `address_hash` is exactly this value. SHA-256 of the normalised address, hex. Every lookup goes through it, and it is the only part of the address an erasure keeps. |  |
| subscription_type_id | string | Filter to rows whose `subscription_type_id` is exactly this value. The subscription type this row belongs to. |  |
| state | string | Filter to rows whose `state` is exactly this value. Where the subscription stands: pending (waiting for the click), confirmed, withdrawn or lapsed (the click never came). Only confirmed can make a send allowed. |  |
| legal_basis | string | Filter to rows whose `legal_basis` is exactly this value. Why a send is allowed: consent_doi (double opt-in), consent_single (imported single opt-in, weaker proof), existing_customer (§7 (3) UWG) or contract (never a basis for advertising). |  |
| consent_text_id | string | Filter to rows whose `consent_text_id` is exactly this value. The published consent text — wording and version — the person agreed to. Null for the existing-customer basis and for imports, which saw no wording. |  |
| locale | string | Filter to rows whose `locale` is exactly this value. The language of the sign-up, used for the confirmation mail and the preference centre. |  |
| market | string | Filter to rows whose `market` is exactly this value. The market code the row was written in, taken from `x-revenexx-market`; '' is the shop as a whole. |  |
| campaign_ref | string | Filter to rows whose `campaign_ref` is exactly this value. The campaign the sign-up came from, as the caller named it (a campaigns id). Attribution only. |  |
| source | string | Filter to rows whose `source` is exactly this value. Where it came from: form, storefront (a shop sign-up box), import, admin, unsubscribe_header (RFC 8058 one-click), preference_centre, order, complaint (a spam report) — and, on events only, system (the lapse job). |  |
| source_ref | string | Filter to rows whose `source_ref` is exactly this value. What exactly it came from: a form id, an order id, a message id, an import id. |  |
| requested_at | string | Filter to rows whose `requested_at` is exactly this value. When the latest sign-up for this address and type arrived. |  |
| confirmation_sent_at | string | Filter to rows whose `confirmation_sent_at` is exactly this value. When the sequencer accepted the confirmation message. Null while none went out — the sign-up stands, the person can ask again. |  |
| confirmed_at | string | Filter to rows whose `confirmed_at` is exactly this value. When the subscription became confirmed: the click, an order (existing customer), an import, or the sign-up itself on a type without double opt-in. |  |
| withdrawn_at | string | Filter to rows whose `withdrawn_at` is exactly this value. When it was withdrawn. |  |
| lapse_at | string | Filter to rows whose `lapse_at` is exactly this value. When a pending sign-up lapses if nobody clicks. |  |
| erased_at | string | Filter to rows whose `erased_at` is exactly this value. When the address was erased on request. The row keeps type, basis, times and the address hash. |  |
| suppression_written_at | string | Filter to rows whose `suppression_written_at` is exactly this value. When the sequencer's suppression received the withdrawal. Null on a withdrawn row means the hourly job will try again. |  |
| suppression_ref | string | Filter to rows whose `suppression_ref` is exactly this value. The id of the suppression this app wrote into the sequencer for the withdrawal, so the sweep can tell this app's own rows from unsubscribes it has to act on. |  |
| register_granted | boolean | Filter to rows whose `register_granted` is exactly this value. Push only: whether the sequencer's push consent register holds a yes for this person, as it last confirmed. Null means a change waits to be reported; the hourly job sends it again until the register confirms it. Empty on other channels. |  |
| external_id | string | Filter to rows whose `external_id` is exactly this value. The key of this record in the system that leads it — a marketing tool, an ERP, an ad platform. Unique per tenant when set; an import matches on it. |  |
| source_synced_at | string | Filter to rows whose `source_synced_at` is exactly this value. When a sync last wrote this record from its source system. Null for a record only ever kept here. |  |
| created_at | string | Filter to rows whose `created_at` is exactly this value. When the row was created. Server-set. |  |
| updated_at | string | Filter to rows whose `updated_at` is exactly this value. When the row was last written. Server-set. |  |
| limit | integer | Page size (default 50, max 200). A larger value is clamped. |  |
| offset | integer | Row offset (default 0). |  |
| order | string | Sort by one column: 'column', 'column.asc' or 'column.desc'. |  |


```http request
POST https://api.revenexx.com/v1/marketing-consents/subscriptions/request
```

** Used by the forms listener and the storefront. Opens (or reopens) a pending subscription, creates the `customers` contact when the address has none (stage `subscriber`), writes the `requested` proof and asks the sequencer for the advertising-free confirmation. The token is in that message only — never in this answer. A confirmed address is answered as it is; a pending one asked again within ten minutes gets no second mail. A type without double opt-in is confirmed at once on the single-opt-in basis. On `channel: push` only the signed-in buyer signs up, for themselves (the address is `contact:<id>` of the contact the gateway named), confirmed at once on `consent_single`, and only while the tenant has marketing by push switched on. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| address | string | Alias for `email` or `phone`, whichever the channel takes. |  |
| attribution | object | Where the latest sign-up came from, as its caller sent it: UTM values, the ad click id and its kind (gclid, fbclid, li_fat_id, msclkid), landing page, referrer and the visitor's consent-banner state { ads, analytics, policy_version, purposes? } — the same object an order carries. Every subscription.* announcement carries it, so an ad platform can be told about a confirmed sign-up when the visitor allowed it. Null for imports, the back office and the existing-customer basis, when none was sent, and after an erasure. Optional. A malformed one is refused with 400 (`invalid_attribution`, `unknown_attribution_field`) naming the field in `details.field`. |  |
| campaign_ref | string | The campaign the sign-up came from, as the caller named it (a campaigns id). Attribution only. |  |
| channel | string | Defaults to email, or sms when only `phone` is sent. |  |
| consent_text_id | string | The published wording the person saw. Without it the newest published version of the type in `locale` is recorded. |  |
| contact_id | string | The contact, when the caller knows it (a signed-in buyer). Skips the lookup. |  |
| email | string | The email address (email channel). |  |
| first_name | string | For a new contact. |  |
| ip | string | The person's IP address, as the storefront saw it. |  |
| last_name | string | For a new contact. |  |
| locale | string | The language of the sign-up (default de). |  |
| page_url | string | The page the sign-up was made on. |  |
| phone | string | The phone number in international form (sms, whatsapp). |  |
| source | string | Where the sign-up was made (default storefront). |  |
| source_ref | string | What exactly it came from: a form id, an order id, a message id, an import id. |  |
| subscription_type | string | The code of the subscription type. |  |
| user_agent | string | The person's browser. |  |


```http request
GET https://api.revenexx.com/v1/marketing-consents/subscriptions/{id}
```

** One subscription by id. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The subscription. |  |


```http request
POST https://api.revenexx.com/v1/marketing-consents/subscriptions/{id}/create-contact
```

** "Kontakt anlegen": on a person's request in the back office, for an imported or older consent — imports and the linking run never create a contact (a real sign-up creates its own). Creates a customers contact with the subscription's address at lifecycle stage `subscriber` and links every subscription of that address to it. Refused when a contact already holds the address: that one is linked with `link-contact` instead, so an address never gets a second person. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The subscription. |  |
| first_name | string | First name, if known. |  |
| last_name | string | Last name, if known. |  |
| organization_id | string | The customers organisation the person works for, if any. |  |


```http request
POST https://api.revenexx.com/v1/marketing-consents/subscriptions/{id}/link-contact
```

** "Kontakt zuordnen": the back office names the customers contact an address belongs to. Every subscription of that address and channel without a contact gets it, as do their consent events and preference link without one; a contact already there is never replaced. The proof itself is not touched. Linking the same contact again changes nothing. customers' consent mirror and the audiences follow at their next hourly run. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The subscription. |  |
| contact_id | string | The customers contact this address belongs to. |  |


```http request
POST https://api.revenexx.com/v1/marketing-consents/subscriptions/{id}/withdraw
```

** Ends the subscription at once, writes the `withdrawn` proof (source admin) and pushes the address into the sequencer's suppression for the type. Withdrawing twice changes nothing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The subscription. |  |
| reason | string | Why, in the operator's words — kept as the proof's source reference. |  |


```http request
GET https://api.revenexx.com/v1/marketing-consents/summary
```

** For the Cockpit's marketing start page „Was steht an?“: who may receive advertising by email as a KPI, and confirmed consents that belong to no contact as something that needs attention (audiences cannot count them). Plain strings in the language of `lang` or Accept-Language (de unless en). The `from`/`to` window the start page sends is accepted and has no effect: nothing here is dated. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| lang | string | Language of the texts; Accept-Language otherwise. |  |
| from | string | Start of the start page's window; not used. |  |
| to | string | End of the start page's window; not used. |  |

