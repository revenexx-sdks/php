# PagesDelivery Service


```http request
GET https://api.revenexx.com/v1/pages/delivery/menus
```

** One call gives a theme its whole chrome: header, footer and account navigation, each under the key the theme looks it up by — of one site, the shop unless `site` says `sales-portal`. Fetch all of them once and index by `id`. A Sales Portal menu answers its typed items: a `page` item carries `page` (`id`, `title`, `slug`, `route`) while that page is published in the portal and is left out while it is not; `builtin` and `link` items come as stored, `hidden` included, so the portal shows its screens in the tenant's order and leaves out the hidden ones. A tenant without a `main` menu gets no entry, which is the portal's cue to show its own default navigation. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. A column this entity does not have, or any other shape, is refused with 400. |  |
| site | string | The site whose menus are answered: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |


```http request
GET https://api.revenexx.com/v1/pages/delivery/page
```

** What a storefront calls to render a URL: `GET /pages/delivery/page?slug=about-us&langcode=de`. Send exactly one selector — `slug`, `route` or `id`. `slug` is matched against the page and then against its translations, so a localized URL resolves to its page; `route` finds the page served at a route, `/` being the home. Only pages of one site are answered — the shop unless `site` says `sales-portal` — so the shop never serves a portal page, by any selector. The portal reads its home page "Heute" as `?site=sales-portal&route=/`; its block fields are the regions the tenant edits around the fixed parts of that screen. Only the PUBLISHED revision is served, so an edit in progress never leaks. What comes back is finished rather than raw: `langcode` is resolved field by field with the page's source language behind it, blocks whose publish window has not opened or has already closed are left out, and every library reference is expanded into the subtree it points at — so a renderer walks the tree it is given and makes no second call for any of it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | The page slug, or the slug of one of its translations, without a leading slash — the path segment the storefront routes. Either this or `id`. |  |
| id | string | The page id, for a storefront that already holds one (from `GET /pages/delivery/pages`). Either this or `slug`. |  |
| route | string | The route the page is served at — `/` for the home, as `route` on the page says. Either this, `slug` or `id`. |  |
| site | string | The site the page is read from: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |
| langcode | string | Language to resolve the tree for, e.g. `de`. Falls back to the page's source language per field, so a partly translated page still renders whole. |  |
| audiences | string | Comma-separated audience codes the visitor belongs to, as the storefront resolved them for a signed-in contact (`POST /v1/audiences/memberships`). Absent means an anonymous visitor: only blocks naming no audience are shown. |  |
| consents | string | Comma-separated consent purposes the consent manager holds for the visitor. A block or pop-up that names a `consent_purpose` is shown only when it is in this list. |  |


```http request
GET https://api.revenexx.com/v1/pages/delivery/pages
```

** The route a sitemap, a static build or a link picker is generated from. Only pages that can be delivered — published AND pointing at the revision a publish wrote, so a page created under a "published" default and never published is not listed — and never a soft-deleted one; `filter` echoes the predicates the route applies on its own. A `?status=` of your own is ignored: this route is the published view by definition. Each page comes with its addresses in every language, the storefront route it is served at when that is not its slug, when it went live, whether it may be indexed, and whether it renders as another record's template. `?updated_since=` keeps a rebuild to the pages that changed. A page that stops being published drops out of this list; that is announced as `page.unpublished`, `page.archived` or `page.trashed`, and a page deleted outright as `page.deleted`, each with the page id as `topic_id`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 100, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. A column this entity does not have, or any other shape, is refused with 400. |  |
| bundle | string | Exact page type — how a theme asks for just its landing pages. The value set belongs to the active theme. |  |
| updated_since | string | Only pages whose record changed at or after this moment (`updated_at`). A publish, a status change and a restore all change it. Anything that is not an ISO 8601 date-time is refused with 400. |  |
| site | string | The site whose published pages are listed — a shop sitemap leaves it out and lists the shop only: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |


```http request
GET https://api.revenexx.com/v1/pages/delivery/popups
```

** What a storefront asks on every page: the pop-ups switched on, inside their window and visible to this visitor — `audiences` and `consents` as for a page; anonymous sees only those naming no audience — with their content resolved in `langcode`. The storefront applies the trigger and the frequency and posts impressions and clicks to the campaigns app (`POST /v1/campaigns/touches`). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| langcode | string | Language to resolve the content for. Falls back to the source language. |  |
| audiences | string | Comma-separated audience codes the visitor belongs to, as the storefront resolved them for a signed-in contact (`POST /v1/audiences/memberships`). Absent means an anonymous visitor: only blocks naming no audience are shown. |  |
| consents | string | Comma-separated consent purposes the consent manager holds for the visitor. A block or pop-up that names a `consent_purpose` is shown only when it is in this list. |  |


```http request
GET https://api.revenexx.com/v1/pages/delivery/preview/{token}
```

** The same shape `GET /pages/delivery/page` answers, built from the UNPUBLISHED working copy instead of the published revision — so a reviewer without an editor account sees exactly what the storefront would render. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| token | string | **Required** The token handed out by POST /pages/editor/{page_id}/preview-grant. |  |
| langcode | string | Language to resolve the tree for. Falls back to the page's source language, per field. |  |


```http request
GET https://api.revenexx.com/v1/pages/delivery/site-settings
```

** What a theme styles the whole storefront with, in one object keyed by setting name, for one site — the shop unless `site` says `sales-portal`. `appearance`, `design` and `customCss` are always present — `null` when the tenant has not set them, which is the theme's cue to use its own default — and any other key the tenant set is answered alongside them. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| site | string | The site whose settings are answered: `shop` (the default) or `sales-portal`. Any other value is refused with 400. |  |


```http request
GET https://api.revenexx.com/v1/pages/delivery/template
```

** Which page a product or a category renders with: `GET /pages/delivery/template?type=product&id=5137` answers `{ "slug": "product-detail" }`, and the theme then renders that page through `GET /pages/delivery/page`. 404 means "use the default template" — no page is assigned, or the one assigned is hidden or not published, so a visitor is never sent to a page delivery would refuse. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| type | string | The kind of record: `product`, `category`, … |  |
| id | string | The record's id in the app that owns it. |  |


```http request
GET https://api.revenexx.com/v1/pages/delivery/version
```

** One value that changes after every write that could change what the other delivery reads answer: a publish, a page hidden or deleted, a menu, a library item, a site setting or a template assignment written. A storefront that keeps delivery answers in its own memory polls this every few seconds and drops them when the value changes. Editor steps short of publishing leave it as it was. `"0"` until the tenant first wrote anything. **

