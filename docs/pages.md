# Pages Service


```http request
GET https://api.revenexx.com/v1/pages/library
```

** The pool an editor picks a reusable block from. A library item is ONE block subtree that many pages share BY REFERENCE — edit the item and every page using it changes — which is what separates it from a template, the other reusable thing here, which copies instead and is at `GET /pages/templates`. So the two filters are the two questions the picker asks: `bundles` narrows to the block types that fit the field being filled, `text` matches the label a person gave the item. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 24, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. A column this entity does not have, or any other shape, is refused with 400. |  |
| bundles | string | Comma-separated block types; an item matching any of them is returned. Note the plural — `?bundle=` (singular) is not read by this route and is ignored. Empty means no filter. |  |
| text | string | Case-insensitive substring search over the item label. Runs in the query, so `page.total` counts the matches. Empty means no search. |  |


```http request
DELETE https://api.revenexx.com/v1/pages/library/{id}
```

** Retires a reusable block. It leaves the picker and every list, but the blocks pointing at it keep their `library_item_id` — the FK's `set null` belongs to a hard delete, and this writes a tombstone. Delivery then skips the expansion for a struck item rather than failing on it, so a page that used it falls back to the block content stored in its own published revision: nothing breaks, but the pages quietly stop tracking each other. Nothing here tells you which pages those are, so establish that before striking it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The library item id. |  |


```http request
GET https://api.revenexx.com/v1/pages/library/{id}
```

** The stored subtree behind one reusable block, so a picker can preview what dropping it into a page would produce. Because delivery expands the reference against THIS row at read time, what comes back is also what every page already using the item is currently rendering — which makes this the call to make before editing one. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The library item id. |  |


```http request
PUT https://api.revenexx.com/v1/pages/library/{id}
```

** The one write in this app whose blast radius is not a single page. Delivery expands a library reference against this row every time it serves, so replacing `tree` re-renders every page that points at the item — published ones included — without any of them being edited, republished or even touched. Nothing warns you first and no revision records it, because the pages did not change; the item did. Changing `label` or `bundle` only moves the item around the picker. Detaching one page from the item, so it keeps a copy of its own, is an editor mutation and not this route. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The library item id. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| bundle | string | The block type this item instantiates. Changing it moves the item to a different part of the picker. |  |
| label | string | What the item is called in the picker. |  |
| metadata | object | The item's own bag, replaced wholesale. This route is the only way to write it — the library item itself is made by the `make_reusable` editor step, which writes none — so an importer creates the item and then names it here. |  |
| tree | object | A block and its whole subtree, serialized. Produced by the editor when a selection is made reusable or saved as a template, and instantiated back into real blocks when one is inserted. |  |


```http request
GET https://api.revenexx.com/v1/pages/menus
```

** The management view of the menus a tenant keeps — `main`, `footer`, `account` and whatever else the theme asks for, each with the key it is looked up by. This route reads no filter at all — a `?menu_key=` is ignored, which the empty `filter` echo shows — so fetch a page and pick, or address one by id. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. A column this entity does not have, or any other shape, is refused with 400. |  |
| site | string | The site whose menus are listed: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |


```http request
POST https://api.revenexx.com/v1/pages/menus
```

** Writes a menu by its KEY rather than by its id, which is what makes theme seeding safe to repeat: a key the tenant already has has its label and items replaced in place, a key it does not have is created. `items` is replaced wholesale and never merged, so sending an empty list empties the navigation. One caveat worth reading before you rely on the idempotence: the key's uniqueness is this route's doing and not the database's — `menu_key` carries an index but no unique constraint — so a duplicate key created any other way leaves this route updating whichever row it finds first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| items | array | The ordered navigation tree. Replaces the stored one completely. A menu of the `sales-portal` site takes typed items only: `{ type: "builtin", key, label?, hidden? }` for a screen the portal ships, `{ type: "page", pageId, label?, hidden? }` for a portal page, `{ type: "link", url, label, hidden? }` for an https address, each with an optional `id`, `icon` and one level of `children`. A label is a text or texts by language (`{ "de": "Heute", "en": "Today" }`). |  |
| label | string | What this menu is called for the people who edit it. Required on a create; an update keeps the label it had when this is left out. |  |
| menuKey | string | The stable slot the theme asks for this menu by. Idempotency is keyed on it: sending an existing key replaces that menu instead of creating a second one. |  |
| site | string | The site the menu belongs to: `shop` (the default) or `sales-portal`. The key is unique per site. |  |


```http request
DELETE https://api.revenexx.com/v1/pages/menus/{id}
```

** Writes the tombstone. The menu drops out of the management list and out of `GET /pages/delivery/menus` in the same moment, so a theme that reads its key gets nothing back and renders nothing — there is no fallback and no error a storefront could act on. The key is free immediately, which means re-seeding the theme is the way back. Check what reads the key before striking it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The menu row id. |  |


```http request
GET https://api.revenexx.com/v1/pages/menus/{id}
```

** One menu and its whole item tree — the ordered links a theme renders as its header, footer or account navigation. `items` is nested, not one level, so this is the entire navigation for that key in a single read. Addressed by ROW ID here; the key a theme knows it by is `menu_key` on the body, and the route that works by key is the upsert. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The menu row id — not the menu key. |  |


```http request
PUT https://api.revenexx.com/v1/pages/menus/{id}
```

** The same write as the upsert, for a caller that already holds the row id — use this when editing a menu a person picked from a list, and the upsert when reconciling a theme's defaults. `menu_key` is deliberately not editable here: the key is the handle every theme reads the menu by, so changing it would empty whatever is rendering that key without anything reporting an error. The menu as `GET /pages/menus/{id}` answered it may be sent back whole: `menu_key` and the other fields of the read are dropped when they repeat the record and refused with 400 when they say something else (`store_owned_field` for `id` and `tenant_id`, `read_only_field` for the rest), and a body that changes nothing is answered with the menu. Any other key is refused with 400 `unknown_field`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The menu row id. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| created_at | string | When the menu was created, as the read answered it. Dropped when it is the same instant, however it is spelled; any other is refused with 400 `read_only_field`. |  |
| created_by | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — it is who created the menu. |  |
| deleted_at | string | The tombstone, as the read answered it — `null` on a live menu, and dropped as such. A value is refused with 400 `read_only_field`: a menu goes to the trash through DELETE. |  |
| id_body | string | The menu id, as the read answered it. Dropped when it is the id in the path; any other id is refused with 400 `store_owned_field`. |  |
| items | array | The ordered navigation tree. Replaces the stored one completely. |  |
| label | string | What this menu is called for the people who edit it. |  |
| menu_key | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — the key is the handle a theme reads the menu by; the upsert by key is where a key is chosen. |  |
| metadata | object | The menu's own bag, replaced wholesale; `null`, as the read answers a menu without one, clears it. This route is the only way to write it — the upsert reads `menuKey`, `label` and `items` and nothing else — so a caller that seeds a menu by key names its metadata here afterwards. |  |
| purge_at | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — it is when a menu in the trash is deleted for good, set by the delete and the nightly purge. |  |
| purge_blocked_reason | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — it is why the nightly purge could not delete a menu in the trash. |  |
| site | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — a menu stays in the site it was created in. |  |
| tenant_id | string | The tenant. A read no longer answers it; a body that still carries it has it dropped when it is the menu's own, and any other is refused with 400 `store_owned_field`. |  |
| updated_at | string | When the record last changed, as the read answered it. Always dropped: the change time is stamped by every write, and a cached read carries an older one. |  |


```http request
GET https://api.revenexx.com/v1/pages/pages
```

** The EDITORIAL index — every live page of the tenant, whatever its status, newest change first. This is the list the Cockpit shows a person: drafts and archived pages are in it, and a row here says nothing about whether a visitor can see the page, because a published status without a published revision still delivers nothing. A storefront wants `GET /pages/delivery/pages` instead, which answers only what is actually servable. Soft-deleted pages are not returned unless `?deleted=only` asks for the trash instead: then ONLY soft-deleted pages come back, most recently deleted first, each carrying its `deleted_at`, and `POST /pages/pages/{id}/restore` brings one back. The two collections never mix in one answer. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. A column this entity does not have, or any other shape, is refused with 400. |  |
| bundle | string | Exact page type. The value set belongs to the active theme, so this app constrains it to a non-empty string and nothing more. |  |
| status | string | Exact lifecycle status. |  |
| q | string | Case-insensitive substring search over the page title and the slug: a page matches when either holds it. `%`, `_` and a backslash match themselves; an asterisk matches any one character, itself included. Runs in the query, so `page.total` counts the matches. Empty means no search. |  |
| deleted | string | Send `only` for the trash: soft-deleted pages instead of live ones, default order `deleted_at.desc`. Every other filter, the search and `order` apply as on the live list. Any other value is refused with 400. |  |
| site | string | The site whose pages are listed: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |


```http request
POST https://api.revenexx.com/v1/pages/pages
```

** Writes two rows, not one: the page itself and the translation row for its source language, so a page is never without the language it was authored in and `GET /pages/delivery/page?slug=` can match a localized URL from the first moment. Everything the caller leaves out comes from the tenant's settings, not from a literal in this app: `bundle` from default_page_bundle, `sourceLanguage` from default_source_language (resolved for the request's market), and the status of both the page and its source translation from default_page_status (draft | published). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| bundle | string | The page type. Omit to take the default_page_bundle setting. |  |
| hostOptions | object | Page-level blökkli display options as a flat `option key → value` map. Theme-defined; usually left out and set later from the editor. |  |
| meta | object | The page's metadata bag (SEO and social fields). Stored and handed back untouched — this app reads no key of it, so the theme decides what goes in. |  |
| route | string | The storefront route the page is served at, when it is not served at its own slug — `/` for the home. Omit or send null for a page served at its slug. A path starting with `/`, without spaces, `?` or `#`; anything else is refused with 400. |  |
| site | string | The site the page belongs to: `shop` (the default) or `sales-portal`. Fixed from now on — slug and route are unique within it, and only its own delivery reads answer the page. |  |
| slug | string | The path segment the storefront routes it under, without a leading slash. Unique per tenant among live pages; omit or send null for a page reached only by id. Nothing here derives one from the title. |  |
| sourceLanguage | string | The language you are authoring in, and the fallback for every later translation. Omit to take the default_source_language setting for the request market. |  |
| templateId | string | Start from a template instead of an empty page: its blocks become the page's blocks, with new ids, in the template's `field_name` (or `content` when it has none), and the page takes the template's `page_bundle` as its type. Nothing is published — the page starts at default_page_status like any other. `GET /pages/templates?page_bundle=` lists the templates for a type, and `is_page_default` marks the one to offer first. Omit or send null for an empty page — the starting point of the type is a suggestion for the dialog and is not applied by itself. |  |
| title | string | What the page is called, in its source language. Shown in the editorial list and searched by `?q=`. |  |


```http request
GET https://api.revenexx.com/v1/pages/pages/bundles
```

** Every page type at least one live page has, with how many pages have it — what a type filter on the editorial list offers. The value set belongs to the active theme and is never published by this app, so this is the only place a client learns which types a tenant actually uses. A type whose last page was deleted is not listed. With `?deleted=only` the same answer is given over the trash. Sorted by type; `bundle` is the value `GET /pages/pages?bundle=` filters by. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| deleted | string | Send `only` for the types in the trash instead of the live pages. Any other value is refused with 400. |  |
| site | string | The site whose page types are counted: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |


```http request
POST https://api.revenexx.com/v1/pages/pages/publish-source-translations
```

** A one-off repair for pages published before version 1.0.1. A publish then kept the status the page's own language was created with, so `GET /pages/delivery/pages` listed a live page's source language as `draft` with no `published_at`. A publish now marks it published; this route does the same for every live, published page whose source language is not, and creates the entry where a page has none. No other language is touched and nothing is published. Each changed page has its `updated_at` stamped, so a reader of the delivery list with `updated_since` picks the change up. A dry run — the default — writes nothing and answers what a real run would change; a second real run finds nothing to change. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| dry_run | boolean | True (the default) answers what would change and writes nothing. False writes it. | 1 |


```http request
POST https://api.revenexx.com/v1/pages/pages/trash/empty
```

** Deletes every page in the trash for good, longest deleted first and at most fifty per call. A page deleted for good takes everything that hangs off it — its translations, blocks, edit state and its log, revisions, comments and preview grants — and cannot be restored; each one is announced as `page.deleted`. Live pages are never touched. A page the data backend refuses to remove stays in the trash and is listed in `blocked` with the reason. POST again while `more` is true. The back office's right, never a buyer's. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |


```http request
DELETE https://api.revenexx.com/v1/pages/pages/{id}
```

** Writes a tombstone. The page leaves every list, every read and all delivery at once, and its slug is immediately free for another page — the unique index counts live rows only. Nothing is erased: the translations, blocks, edit state, revisions, comments and preview grants that hang off the page all keep their rows, because their `on delete cascade` belongs to a hard delete and this is not one. So a page comes back intact through `POST /pages/pages/{id}/restore`, and until then it is listed in the trash at `GET /pages/pages?deleted=only`; `POST /pages/pages/{id}/purge` or `POST /pages/pages/trash/empty` deletes it for good. Announced as `page.trashed`, with the page id as `topic_id`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The page id. |  |


```http request
GET https://api.revenexx.com/v1/pages/pages/{id}
```

** One page RECORD: what it is called, where it routes, what type it is, which revision is live. Not its content — the blocks are not on this row and no expansion here returns them. The editor reads them with `GET /pages/editor/{page_id}/state`, a renderer with `GET /pages/delivery/page`. A soft-deleted page answers 404 exactly like one that never existed, so this is also the check for whether an id is still good. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The page id. |  |


```http request
PUT https://api.revenexx.com/v1/pages/pages/{id}
```

** Corrects the page RECORD — the six fields an editor changes without opening the visual editor, which are `title`, `slug`, `route`, `status`, `meta` and `bundle`, and no others. The page as `GET /pages/pages/{id}` answered it may be sent back whole with some of those changed: every other field of the read is dropped when it repeats the record and refused with 400 when it says something else (`store_owned_field` for `id` and `tenant_id`, `read_only_field` for the rest, `details.field` naming it), and a body that changes nothing is answered with the record and writes nothing. A key that is neither one of the six nor a field of the read is refused with 400 (`unknown_field`, naming the keys) and nothing is written — only `_actor` and `at`, which every write may carry, are accepted besides. The block tree is unreachable from here by design: content moves only through the editor's mutation log, so a caller cannot half-edit a page behind the undo history's back. Two consequences worth knowing before you call it: a slug and a route are each unique among live pages, so claiming one that is held answers 409; and a page becomes published only through `POST /pages/editor/{page_id}/publish`, which writes the revision delivery serves — writing `status: published` here onto a page that is not published is refused with 400, while a published page may be sent the status it already has. Setting a published page back to draft announces `page.unpublished`, and archiving a page announces `page.archived`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The page id. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| analyze_ignored | array | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — ignored findings change through the editor's `set_ignored_analyze` step. |  |
| bundle | string | The page type. Changing it changes which template the theme renders. |  |
| created_at | string | When the page was created, as the read answered it. Dropped when it is the same instant, however it is spelled; any other is refused with 400 `read_only_field`. |  |
| created_by | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — it is who created the page. |  |
| deleted_at | string | The tombstone, as the read answered it — `null` on a live page, and dropped as such. A value is refused with 400 `read_only_field`: a page goes to the trash through DELETE. |  |
| host_options | object | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — display options change through the editor's `update_host_options` step. |  |
| id_body | string | The page id, as the read answered it. Dropped when it is the id in the path; any other id is refused with 400 `store_owned_field`. |  |
| meta | object | The page's metadata bag. Replaced wholesale, not merged. |  |
| published_revision_id | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — only `POST /pages/editor/{page_id}/publish` moves the live revision. |  |
| purge_at | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — it is when a page in the trash is deleted for good, set by the delete and the nightly purge. |  |
| purge_blocked_reason | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — it is why the nightly purge could not delete a page in the trash. |  |
| route | string | The storefront route the page is served at — `/` makes it the home. A route another live page holds answers 409 naming that page; null or an empty string clears it, and the page is served at its slug again. A path starting with `/`, without spaces, `?` or `#`; anything else is refused with 400. |  |
| search_text | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — the database computes it from the title and the slug. |  |
| site | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — a page stays in the site it was created in. |  |
| slug | string | The path segment the storefront routes it under. Sending a slug another live page holds answers 409; sending null makes the page unreachable by path. |  |
| source_language | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — the language a page is authored in is chosen when it is created. |  |
| status | string | The lifecycle status. `draft` and `archived` take a page off the storefront. `published` is refused unless the page already is published — only `POST /pages/editor/{page_id}/publish` makes a page published, because it writes the revision delivery serves. |  |
| tenant_id | string | The tenant. A read no longer answers it; a body that still carries it has it dropped when it is the page's own, and any other is refused with 400 `store_owned_field`. |  |
| title | string | The page title in its source language. |  |
| updated_at | string | When the record last changed, as the read answered it. Always dropped: the change time is stamped by every write, and a cached read carries an older one. |  |
| updated_by | string | As the read answered it. Dropped when it repeats the record; any other value is refused with 400 `read_only_field` — it is stamped from the person acting. |  |


```http request
POST https://api.revenexx.com/v1/pages/pages/{id}/duplicate
```

** Creates a new page from what the source SHOWS: its blocks as they stand, which after a publish are the live tree, every language's title, its type, language, display options and metadata. An open draft on the source is not copied — it lives in the source's edit state, not in its blocks. Every block of the copy gets a new id, so editing the copy never touches the source, while a block that references a library item keeps referencing it. The copy is unpublished, has no revisions and no edit state, and starts at default_page_status. With an empty body (`{}`) its title is the source's plus a copy suffix in the source language and it has no slug, so it collides with nothing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The page to copy. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| slug | string | The path segment to route the copy under. Omit or send null for none — the source's slug stays the source's. One another live page or a live page's translation holds answers 409. |  |
| title | string | The copy's title in its source language. Omit for the source title plus `(Kopie)` / `(copy)`. |  |


```http request
POST https://api.revenexx.com/v1/pages/pages/{id}/purge
```

** Deletes one page in the trash for good, with everything that hangs off it — its translations, blocks, edit state and its log, revisions, comments and preview grants. It cannot be restored afterwards, and it is announced as `page.deleted`. Only a page already in the trash: a live page is refused with 409, so destroying one always takes a DELETE first. The back office's right, never a buyer's. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The page in the trash, as `GET /pages/pages?deleted=only` lists it. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |


```http request
POST https://api.revenexx.com/v1/pages/pages/{id}/restore
```

** Clears the tombstone, and that is the whole restore: a soft delete never touched the translations, blocks, edit state, revisions, comments or preview grants, so the page returns to every list, read and delivery exactly as it was, including its published revision. Only the slug and the route can have moved on — deleting freed both, so another live page may hold one now. Then the page stays in the trash and the call answers 409; free or change the other page's slug or route and restore again. A restore is announced as `page.restored`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The deleted page, as the trash lists it. |  |


```http request
GET https://api.revenexx.com/v1/pages/pages/{id}/revisions
```

** One entry per publication, newest first, which is the order a history is read in and the one this route sorts by unless `order` says otherwise. The `snapshot` — the whole published page, in every language — is deliberately not in the index: it is page-sized, and nothing that renders a history needs it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The page whose history to read. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. A column this entity does not have, or any other shape, is refused with 400. |  |
| label | string | Exact revision label — the name a publication was made under. An equality, not a search. |  |
| created_by | string | Exact user id of whoever published. |  |
| created_by_name | string | Exact display name recorded at publish time. |  |
| created_at | string | Exact publication timestamp, RFC 3339. Equality only — this data plane has no range operator, so walk the history with `order=created_at.desc` and `limit` instead. |  |


```http request
GET https://api.revenexx.com/v1/pages/popups
```

** The library items of the bundle `popup` — the Cockpit list, and the read the campaigns calendar makes for one campaign (`?campaign_ref=`). Never a soft-deleted one. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. A column this entity does not have, or any other shape, is refused with 400. |  |
| campaign_ref | string | Only the pop-ups one campaign claimed. |  |


```http request
POST https://api.revenexx.com/v1/pages/popups
```

** A pop-up is a library item of the bundle `popup`: `tree` is its content (edited like any library item), `popup` how it appears, `campaign_ref` the campaign it counts for. The settings are checked here; the storefront reads the live ones from `GET /pages/delivery/popups`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| campaign_ref | string | The campaign it belongs to. |  |
| label | string | What the pop-up is called in the library. |  |
| metadata | object | The item's own bag, stored as given. |  |
| popup | object | How a pop-up appears. Unknown keys are refused (400 `invalid_popup`). |  |
| tree | object | The content as a block tree `{ bundle, props, props_i18n, children }`. Default an empty `popup` block. |  |


```http request
PUT https://api.revenexx.com/v1/pages/popups/{id}
```

** Partial update. `popup` is merged over what is stored and then checked whole, so a caller may send only what it changes; `campaign_ref: null` releases it from its campaign. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The pop-up (library item) id. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| campaign_ref | string | Claim for a campaign, or null to release. |  |
| label | string | A new name. |  |
| metadata | object | Replace the bag. |  |
| popup | object | What changes; merged over the stored settings and checked whole. |  |
| tree | object | Replace the content. |  |


```http request
POST https://api.revenexx.com/v1/pages/seed
```

** The target of a theme install: hand it the theme's default pages, menus, library items and site settings. In `fill` mode — the default — it creates whatever is missing and leaves everything else alone: idempotent by page `slug`, menu key, library item label and setting key, so re-running after a theme update adds only the new ones and never overwrites what an editor has since changed, and a setting the tenant has set keeps its value. In `reset` mode every section the body carries REPLACES the tenant's own content of that kind: the live pages, menus or library items are soft-deleted first, exactly as their delete does it — so they wait in the trash and can be restored — and the site settings are removed, then the section is seeded as in fill. A section the body leaves out is not touched in either mode, and nothing reaches beyond the calling tenant. A seeded page is published on the spot, immediately servable by delivery: the default_page_status setting deliberately does not apply, because a theme that activates with invisible pages looks broken. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| library | array | The reusable blocks to create. Idempotent by label among live items. One without a label or without a block tree is reported under `skipped`. |  |
| menus | array | The menus to create. One with no key or no label is reported under `skipped`. |  |
| mode | string | `fill` (the default) adds what is missing and keeps everything that exists. `reset` replaces every section that is sent — pages, menus and library items go to the trash first, site settings are removed — and must be asked for by name. |  |
| pages | array | The pages to create. One that has no `slug` or no `title` is reported under `skipped` rather than refused, so one bad entry never loses the rest. |  |
| settings | object | Site settings by key — the same values `PUT /pages/settings/site/{key}` stores. In fill only keys the tenant has not set are written; in reset every existing key is removed first. A key that is not a valid setting name, an empty value or one over 128 KiB is reported under `skipped`. |  |
| site | string | The site the pages, menus and settings are seeded into, and the only one a reset takes anything from: `shop` (the default) or `sales-portal`. Idempotency keys are per site. The library is shared and is seeded with the shop only. |  |


```http request
GET https://api.revenexx.com/v1/pages/settings/site
```

** Every site setting the tenant has set, ordered by key — what a theme styles the whole storefront with: its appearance, its design tokens, its custom CSS. Not paged: a tenant holds a handful of keys, and this is the whole set in one read. A key nobody set is simply absent here; `GET /pages/delivery/site-settings` is the read that answers it as `null`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| site | string | The site the setting belongs to: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |


```http request
DELETE https://api.revenexx.com/v1/pages/settings/site/{key}
```

** Takes the value away, so the key reads as unset again — absent from the list, `null` on delivery, which is where a theme falls back to its own default. Not a tombstone: there is nothing to restore, and setting the key again starts afresh. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The setting key: a lower-case letter, then letters and digits, 64 characters at most. The storefront themes read `appearance`, `design` and `customCss`. |  |
| site | string | The site the setting belongs to: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |


```http request
GET https://api.revenexx.com/v1/pages/settings/site/{key}
```

** One key, with who set it and when. A key the tenant never set answers 404 rather than an empty value, so an editor can tell "not set" from "set to nothing". **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The setting key: a lower-case letter, then letters and digits, 64 characters at most. The storefront themes read `appearance`, `design` and `customCss`. |  |
| site | string | The site the setting belongs to: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |


```http request
PUT https://api.revenexx.com/v1/pages/settings/site/{key}
```

** Stores the value under the key, creating the key or replacing its value — both answer 200 with the stored row, because after either call the key holds exactly what was sent. The value is replaced whole, never merged. A key of the tenant's own holds any JSON; the three keys every storefront theme reads are refused in another shape — `appearance` and `design` take an object, `customCss` a string. A tenant holds at most 200 keys, the most one read answers: a new key beyond them is refused with 409, while the keys already held can always be set again. It reaches every storefront of the tenant at once, through `GET /pages/delivery/site-settings`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The setting key: a lower-case letter, then letters and digits, 64 characters at most. The storefront themes read `appearance`, `design` and `customCss`. |  |
| site | string | The site the setting belongs to: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| value | any | The value, as JSON. `appearance` and `design` hold objects, `customCss` a string; any other key holds whatever the theme reading it expects. Under `design`, `brand_profile` names a brand profile in Ledger, and `logo`, `favicon`, `primary` and `footer` (`phone`, `email`, `hours`) override it; null or absent follows. At most 128 KiB serialized. |  |


```http request
GET https://api.revenexx.com/v1/pages/template-assignments
```

** Which records render with which page: one entry per product or category that has a page of its own as its template. Every other record renders with the theme's default template, so an absent record is not an error. Filter by `resource_type` for one kind of record, by `page_slug` for everything one page is the template of. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. A column this entity does not have, or any other shape, is refused with 400. |  |
| resource_type | string | Exact record type — the assignments of every product, say. |  |
| page_slug | string | Exact page slug — which records render with this page. |  |


```http request
DELETE https://api.revenexx.com/v1/pages/template-assignments/{resource_type}/{resource_id}
```

** Takes the page away from the record, which then renders with the theme's default template again. The page itself is not touched. Not a tombstone: the assignment is gone, and assigning a page again starts afresh. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| resource_type | string | **Required** The kind of record: `product`, `category`, … Lower case. |  |
| resource_id | string | **Required** The record's id in the app that owns it. This app never looks it up. |  |


```http request
PUT https://api.revenexx.com/v1/pages/template-assignments/{resource_type}/{resource_id}
```

** Makes a page the template one record renders with, replacing any page assigned before — the record is the address, so a second PUT moves it rather than adding another. The page is named by its slug and has to be a live page when the call is made; it need not be published yet, but the storefront only uses it once it is. Answers 200 with the stored assignment either way. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| resource_type | string | **Required** The kind of record: `product`, `category`, … Lower case. |  |
| resource_id | string | **Required** The record's id in the app that owns it. This app never looks it up. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| pageSlug | string | The slug of the page that renders as this record's template. |  |


```http request
GET https://api.revenexx.com/v1/pages/templates
```

** The filters are the ones listed here and no others — any other query key is refused with 400 (`unknown_filter`), the blocks (`tree`) among them. Each is an exact match: `?page_bundle=standard&field_name=content` is how a picker asks for the templates offered in one place, and `?page_bundle=standard&is_page_default=true` is how a "new page" flow finds the one to suggest — at most one per type. `?is_default=true` lists the editor's block defaults, which are never a page's starting point. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. A column this entity does not have, or any other shape, is refused with 400. |  |
| id | string | Exact template id. |  |
| label | string | Exact label. An equality, not a search — there is no substring search on this route. |  |
| description | string | Exact description text. An equality, so it is the round-trip of the value a picker already showed, not a search. |  |
| page_bundle | string | Exact page type the template is offered on. A template offered everywhere has no page_bundle and is not returned by this filter. |  |
| field_name | string | Exact field the template is offered in. |  |
| is_default | boolean | Whether the template is the page editor's block default: auto-applied when a block of its type is added. Says nothing about new pages. |  |
| is_page_default | boolean | Whether the template is the starting point for new pages of its page_bundle. With `page_bundle`, it answers at most one template. |  |
| created_by | string | Exact user id of whoever saved the template. |  |
| created_at | string | Exact creation timestamp, RFC 3339. Equality only — there is no range operator here, so walk the list with `order` instead. |  |
| updated_at | string | Exact last-change timestamp, RFC 3339. Equality only. |  |


```http request
DELETE https://api.revenexx.com/v1/pages/templates/{id}
```

** Removes the template row outright. This is the one delete in the app that is not a tombstone — `templates` carries no `deleted_at` — so it cannot be undone and the id will not come back. Nothing else breaks by it: pages built from the template hold their own copy of the blocks and never referenced the row. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The template id. |  |


```http request
GET https://api.revenexx.com/v1/pages/templates/{id}
```

** The blocks a page would START from if an editor picked this template — read it to preview the insert. A template is a COPY source, the opposite of a library item: nothing links back from the pages already built from it, so this tells you what future pages get and nothing about existing ones. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The template id. |  |


```http request
PATCH https://api.revenexx.com/v1/pages/templates/{id}
```

** Edits what a future page will start from. Because templates copy rather than share, this reaches nothing that already exists — pages built from it keep the blocks they were handed, which is exactly the property that makes a template safe to edit and a library item dangerous. Two fields mark a template, and they mean different things: `is_default` is the page editor's block default (auto-applied when a block of its type is added, so only for a single-block template), and `is_page_default` is the starting point a "new page" dialog suggests for its `page_bundle`. A type has at most one starting point: naming a second answers 409 with the one in the way in `details.existing`, so unset it there first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The template id. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| description | string | A sentence about when to reach for it, shown next to the label. |  |
| field_name | string | The field this template is offered in. Null offers it in every field. |  |
| is_default | boolean | The page editor's block default: auto-apply this template when a block of its type is added. Only for a single-block template; true on a template of several blocks answers 400. |  |
| is_page_default | boolean | Make this template the starting point a "new page" dialog suggests for its `page_bundle`, or stop it being one. Null means false. Needs a `page_bundle`; a second starting point for the same type answers 409. |  |
| label | string | What the template is called in the picker. |  |
| page_bundle | string | The page type this template is offered on. Null offers it on every page type — refused while the template is the starting point of its type. |  |
| tree | array | The blocks the template inserts, in order. Replaces the stored tree completely. |  |


```http request
PUT https://api.revenexx.com/v1/pages/templates/{id}
```

** Edits what a future page will start from. Because templates copy rather than share, this reaches nothing that already exists — pages built from it keep the blocks they were handed, which is exactly the property that makes a template safe to edit and a library item dangerous. Two fields mark a template, and they mean different things: `is_default` is the page editor's block default (auto-applied when a block of its type is added, so only for a single-block template), and `is_page_default` is the starting point a "new page" dialog suggests for its `page_bundle`. A type has at most one starting point: naming a second answers 409 with the one in the way in `details.existing`, so unset it there first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The template id. |  |
| _actor | object | Optional. The person a server acts for, so steps, comments and edit states carry their name. Attribution, not a credential: when the gateway names the acting person, that person wins and `_actor` only lends a name to the same id; otherwise `_actor` names the actor; without either, the actor is the identity the call was made with. A caller that presents the person's own token names the same id as that token's subject, so reads, which have no body, resolve to the same person. |  |
| description | string | A sentence about when to reach for it, shown next to the label. |  |
| field_name | string | The field this template is offered in. Null offers it in every field. |  |
| is_default | boolean | The page editor's block default: auto-apply this template when a block of its type is added. Only for a single-block template; true on a template of several blocks answers 400. |  |
| is_page_default | boolean | Make this template the starting point a "new page" dialog suggests for its `page_bundle`, or stop it being one. Null means false. Needs a `page_bundle`; a second starting point for the same type answers 409. |  |
| label | string | What the template is called in the picker. |  |
| page_bundle | string | The page type this template is offered on. Null offers it on every page type — refused while the template is the starting point of its type. |  |
| tree | array | The blocks the template inserts, in order. Replaces the stored tree completely. |  |


```http request
GET https://api.revenexx.com/v1/pages/vocabularies
```

** Discovery for the vocabulary routes: the enums this app publishes, each with its name, its title and what it is for, and none of them unpacked — the permitted values are not on this route, only on the one that serves a single vocabulary. Names: edit-state-statuses, page-statuses, sites, translation-statuses. Fetch one with GET /pages/vocabularies/{name}; a client holding the qualified pair 'pages.<name>' builds that URL from the pair alone. **


```http request
GET https://api.revenexx.com/v1/pages/vocabularies/{name}
```

** One vocabulary unpacked: every value the column permits, each with the title to show for it, the sentence explaining it and the badge tone to render it in — everything a select or a status pill needs, so nothing downstream keeps its own copy of the labels. The values are read out of the column's CHECK constraint, so the served set IS the enforced set and the two cannot drift — a value added to the constraint appears here even before anyone labels it, titled from its own key. Values come back in constraint order, which is the order a select should offer. 'closed' says the set is exhaustive, so a value outside it is stale data rather than a missing label. Names: edit-state-statuses, page-statuses, sites, translation-statuses. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** The vocabulary name — the part after the dot in the qualified id. |  |

