# Integrations Service


```http request
GET https://api.revenexx.com/v1/integrations/credential-types
```

** Returns the latest registered version of each credential type. **


```http request
GET https://api.revenexx.com/v1/integrations/credential-types/{slug}
```

** Returns the latest registered version of the credential type identified
by its namespaced slug. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | **Required** Namespaced credential type slug. |  |


```http request
GET https://api.revenexx.com/v1/integrations/credentials
```

** Returns the current tenant's credential instances, optionally filtered to
a single credential type via `?type={slug}`. Secrets are never exposed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| type | string | Filter by credential type slug. |  |


```http request
POST https://api.revenexx.com/v1/integrations/credentials
```

** Validates the submitted `config` against the credential type's declared
fields, then stores it encrypted. Returns 201 with the masked instance.

An optional `network` routes the credential through one of the tenant's
VPN routes (PO-829). It is accepted only for a type that declares which
fields a route replaces, and only for an existing route of the kind the
type declares; otherwise 422 naming `network`. Those fields are then not
required, because the route supplies them. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| config | object | Connection data for the credential type. The accepted fields are defined by the type manifest; stored encrypted and never returned. |  |
| credential_type_slug | string | Slug of a registered credential type the instance is created for. Must match an existing stored value. |  |
| name | string | Human-readable label, unique per tenant. Must not be greater than 191 characters. |  |
| network | string | How the credential reaches its system: null for the public internet, or a VPN route of the tenant. Only for a credential type that declares which fields a route replaces, and the route must be of the kind the type declares. Optional. |  |


```http request
POST https://api.revenexx.com/v1/integrations/credentials/test
```

** Runs the broker connection test against an inline type + config, before
the instance is persisted. Non-blocking. An optional `network` tests
through that VPN route, checked as on create; a route that cannot be
used answers `ok: false` with its `code`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| config | object | Inline connection data to exercise the type's connection test, before any instance is persisted. |  |
| credential_type_slug | string | Slug of the credential type to test the inline config against. Must match an existing stored value. |  |
| network | string | A VPN route to test through, of the kind the type declares; its current endpoint replaces the declared fields for this test. Optional. |  |


```http request
DELETE https://api.revenexx.com/v1/integrations/credentials/{id}
```

** Delete a credential **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The ID of the credential. |  |


```http request
GET https://api.revenexx.com/v1/integrations/credentials/{id}
```

** Show a credential **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The ID of the credential. |  |


```http request
PATCH https://api.revenexx.com/v1/integrations/credentials/{id}
```

** Updates the name, `config` and/or `network`. When `config` is supplied it
is re-validated against the credential type's declared fields; a
`network` is checked as on create, and `null` returns the credential to
the public internet. A secret left blank keeps the stored one — unless the
same edit changes any other value: a stored secret is only sent where it
was entered for, so that edit is refused and the secret has to be entered
again. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The ID of the credential. |  |
| config | object | Replacement connection data, re-validated against the credential type manifest. Optional; stored encrypted and never returned. |  |
| name | string | New human-readable label, unique per tenant. Optional. Must not be greater than 191 characters. |  |
| network | string | How the credential reaches its system: null for the public internet, or a VPN route of the tenant of the kind the type declares. Optional; omitted keeps the stored value. |  |


```http request
POST https://api.revenexx.com/v1/integrations/credentials/{id}/test
```

** Runs the credential type's connection test in the broker against the
stored config and records the outcome on the instance (`last_test_at`,
`last_test_ok`, `last_test_message`), so the answer to "do these
credentials actually work?" survives a reload — `status` cannot answer
that, it only tracks the OAuth refresh lifecycle. The stored config is
never modified.

`message` — answered and stored alike — is either one string or one
sentence per language (`{"de": "…", "en": "…"}`), as the credential type
wrote it (PO-400); the reader picks the language. Rows tested before that
hold a plain string.

An optional `config` tests an edit before it is saved: the stored config
with these values laid over it, exactly as an update would merge them — a
secret left blank keeps the stored one, unless the same edit changes any
other value, which is refused (422). Such a test is recorded only when
the values it tried are the stored ones; `recorded` says which it was. It
takes the `update` ability rather than `view`, because an overlay that
keeps a stored secret and changes where it is sent (a host, a base URL)
would otherwise hand that secret to whoever can read the credential.

A credential with a `network` is tested through that VPN route
(PO-829): the route's current endpoint replaces the fields the type
declares, and the stored values are left as they are. An optional
`network` tries another route (or `null`, the public internet) the way
an edit is tried. A route that cannot be used answers `ok: false` with
`code` `VPN_UNAVAILABLE` (its connection is not active) or
`VPN_ROUTE_MISSING` (it is gone), and is not recorded: it says nothing
about the access data. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The ID of the credential. |  |
| config | object | Edited connection data to try instead of the stored data, merged over it the way an update merges. Optional. |  |


```http request
GET https://api.revenexx.com/v1/integrations/dead-letters
```

** Every trigger firing across the tenant that never became a run, newest
first. Optionally narrowed by handling state, by workflow and by a time
window.

The sibling of `GET /v1/runs`: a firing that produced a run belongs
there, one that produced none belongs here. Each row names the workflow
it belongs to, which the per-workflow list can leave to the request path
and this one cannot.

No total is reported — `GET /v1/dead-letters/summary` answers "how many",
including the count of those still waiting. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| status | array | Restrict to firings in these handling states. One value, or several comma-separated (pending, replayed, discarded). |  |
| workflow_id | integer | Restrict to firings of one workflow. A workflow of another tenant is rejected. Must be at least 1. |  |
| since | string | Only firings captured at or after this instant. Must be a valid date. |  |
| until | string | Only firings captured at or before this instant. Must not precede `since`. Must be a valid date. Must be a date after or equal to <code>since</code>. |  |
| page | integer | Page number to retrieve (1-based). Defaults to 1. Must be at least 1. |  |
| per_page | integer | Firings per page. Clamped to the configured maximum (100) rather than rejected. |  |
| search | string | Not accepted: missed firings are not searched by text. A request that sends a value is refused with 422. |  |


```http request
GET https://api.revenexx.com/v1/integrations/dead-letters/summary
```

** How many firings never became runs, broken down by handling state, under
exactly the narrowing `GET /v1/dead-letters` accepts.

`by_status.pending` is the count the studio shows on its Missed runs tab
and on the dashboard: the firings still waiting to be sent through or put
aside. Every state appears, zeros included, so "none waiting" cannot read
as "not loaded yet". **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| status | array | Restrict to firings in these handling states. One value, or several comma-separated (pending, replayed, discarded). |  |
| workflow_id | integer | Restrict to firings of one workflow. A workflow of another tenant is rejected. Must be at least 1. |  |
| since | string | Only firings captured at or after this instant. Must be a valid date. |  |
| until | string | Only firings captured at or before this instant. Must not precede `since`. Must be a valid date. Must be a date after or equal to <code>since</code>. |  |
| page | integer | Page number to retrieve (1-based). Defaults to 1. Must be at least 1. |  |
| per_page | integer | Firings per page. Clamped to the configured maximum (100) rather than rejected. |  |
| search | string | Not accepted: missed firings are not searched by text. A request that sends a value is refused with 422. |  |


```http request
POST https://api.revenexx.com/v1/integrations/dead-letters/{id}/discard
```

** Marks the dead letter `discarded` without starting a run. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The dead letter id. |  |


```http request
POST https://api.revenexx.com/v1/integrations/dead-letters/{id}/replay
```

** Starts a fresh run from the captured trigger payload + handle. Requires
the workflow to be runnable again; marks the dead letter `replayed`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The dead letter id. |  |


```http request
GET https://api.revenexx.com/v1/integrations/nodes
```

** Returns the registered nodes ordered by `slug` ascending, then
semver descending. Optionally filters to a single namespace via the
`namespace` query parameter. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| namespace | string | Filter by the slug-derived namespace (e.g. `revenexx`). |  |
| fields | string | Return a slim projection of each manifest. Only `summary` is accepted: it keeps what a listing needs to name, draw and group a node (`slug`, `version`, `category`, `name`, `description`, `icon`, `groups`, `paletteOrder`, `keywords`, `images`, `iteration`, and the ports trimmed to what an edge is drawn between) and leaves out the settings schemas — including the per-field `dynamic` / `dependsOn` / `dynamic-schema` markers, which a `config:resolve` walk has to read from the full manifest. The response then carries `"fields": "summary"` next to `data`. |  |
| fields_body | string |  |  |


```http request
GET https://api.revenexx.com/v1/integrations/nodes/{slug}/versions
```

** Returns the registered versions for a given slug, semver-descending.
The slug must match at least one stored row, otherwise a 404 is
returned — there's no representation for "an empty list of
versions". The response intentionally only contains version
strings; callers that need the full row should follow up with
`GET /nodes/{slug}/{version}`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | **Required** Full node slug. |  |


```http request
GET https://api.revenexx.com/v1/integrations/nodes/{slug}/{version}
```

** Returns a single node by `(slug, version)`. The version may be the
literal string `latest`, in which case the highest semver registered
for the slug is returned, or `channel`, in which case the version the
tenant's release channel resolves to is returned — what a workflow step
pinned to `channel` runs. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | **Required** Full node slug. |  |
| version | string | **Required** Semver, or the alias `latest` or `channel`. |  |


```http request
GET https://api.revenexx.com/v1/integrations/nodes/{slug}/{version}/usage
```

** Counts the workflows, across every tenant, and the templates whose
definition uses this version — as numbers only, since they belong to
other tenants. The publisher reads this before retiring a version. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | **Required** Full node slug. |  |
| version | string | **Required** Exact semver; the alias `latest` is rejected. |  |


```http request
GET https://api.revenexx.com/v1/integrations/packages
```

** Get a list of all the project's integration node packages. You can use the query params to filter your results. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| queries | array | Result filters, paging and ordering. Repeat the parameter once per query — `?queries=…&queries=…` — and make each value a JSON object, e.g. `{"method":"limit","values":[25]}`. The bracketed spellings `queries[]=` and `queries[0]=` are accepted too; the `limit(25)` call syntax is not. See “Query parameters” in this document's introduction. Filterable attributes, besides `$id`, `$createdAt`, `$updatedAt` and `$sequence`: name, enabled, deploymentId, buildCommand, installCommand, installationId |  |
| search | string | Search term to filter your list results. Max length: 256 chars. |  |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. |  |


```http request
POST https://api.revenexx.com/v1/integrations/packages
```

** Create a new integration node package. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| enabled | boolean | Is integration enabled? |  |
| installationId | string | Installation ID of the platform's VCS (Version Control System) integration to deploy from. |  |
| integrationId | string | Integration ID. Choose a custom ID or generate a random ID with `ID.unique()`. |  |
| logging | boolean | When disabled, build logs and errors are excluded. |  |
| name | string | Integration name. Max length: 128 chars. |  |
| providerBranch | string | Production branch for the repo linked to the integration. |  |
| providerRepositoryId | string | Repository ID of the repo linked to the integration. |  |
| providerRootDirectory | string | Path to the package in the linked repo. |  |
| providerSilentMode | boolean | In silent mode, no comments are made on commits and pull requests. |  |
| vcsPreviewsEnabled | boolean | Whether pull request events create preview deployments and PR comments. |  |
| vcsTriggerMode | string | Controls when a VCS deployment is triggered. "push" deploys on every branch push, "tag" deploys only when a tag is pushed or a GitHub release is published. |  |


```http request
DELETE https://api.revenexx.com/v1/integrations/packages/{packageId}
```

** Delete an integration by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |


```http request
GET https://api.revenexx.com/v1/integrations/packages/{packageId}
```

** Get an integration by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |


```http request
PUT https://api.revenexx.com/v1/integrations/packages/{packageId}
```

** Update an integration by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |
| enabled | boolean | Is integration enabled? |  |
| installationId | string | Installation ID of the platform's VCS (Version Control System) integration to deploy from. |  |
| logging | boolean | When disabled, build logs and errors are excluded. |  |
| name | string | Integration name. Max length: 128 chars. |  |
| providerBranch | string | Production branch for the repo linked to the integration. |  |
| providerRepositoryId | string | Repository ID of the repo linked to the integration. |  |
| providerRootDirectory | string | Path to the package in the linked repo. |  |
| providerSilentMode | boolean | In silent mode, no comments are made on commits and pull requests. |  |
| vcsPreviewsEnabled | boolean | Whether pull request events create preview deployments and PR comments. |  |
| vcsTriggerMode | string | Controls when a VCS deployment is triggered. "push" deploys on every branch push, "tag" deploys only when a tag is pushed or a GitHub release is published. |  |


```http request
GET https://api.revenexx.com/v1/integrations/packages/{packageId}/deployments
```

** Get a list of all the integration's code deployments. You can use the query params to filter your results. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |
| queries | array | Result filters, paging and ordering. Repeat the parameter once per query — `?queries=…&queries=…` — and make each value a JSON object, e.g. `{"method":"limit","values":[25]}`. The bracketed spellings `queries[]=` and `queries[0]=` are accepted too; the `limit(25)` call syntax is not. See “Query parameters” in this document's introduction. Filterable attributes, besides `$id`, `$createdAt`, `$updatedAt` and `$sequence`: buildSize, sourceSize, totalSize, buildDuration, status, activate, type |  |
| search | string | Search term to filter your list results. Max length: 256 chars. |  |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. |  |


```http request
POST https://api.revenexx.com/v1/integrations/packages/{packageId}/deployments
```

** Create a new integration deployment from a gzipped tar archive of the node package directory. The build publishes the package and registers the version in the integrations registry as a release round. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |
| activate | boolean | Automatically activate the deployment when it is finished building. |  |
| code | file | Gzip file with the node package directory (package.json at its root). When used with the CLI, pass the path to the package directory, and the CLI will package it. |  |
| releaseMode | string | Release mode: `deploy` releases the version once its round is approved; `preview` makes it a candidate the vendor accepts after checking it. |  |


```http request
POST https://api.revenexx.com/v1/integrations/packages/{packageId}/deployments/vcs
```

** Create a deployment when an integration is connected to VCS.

This endpoint lets you create a deployment from a branch or commit. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |
| activate | boolean | Automatically activate the deployment when it is finished building. |  |
| reference | string | VCS reference to create deployment from. Depending on type this can be: branch name, commit hash |  |
| type | string | Type of reference passed. Allowed values are: branch, commit |  |


```http request
GET https://api.revenexx.com/v1/integrations/packages/{packageId}/deployments/{deploymentId}
```

** Get an integration deployment by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |
| deploymentId | string | **Required** Deployment ID. |  |


```http request
GET https://api.revenexx.com/v1/integrations/packages/{packageId}/releases
```

** List the release rounds of this integration as the
integrations registry holds them: version, round number,
state (submitted, candidate, approved, rejected), release
mode, gate results, decision deadline and rejection reason. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |


```http request
POST https://api.revenexx.com/v1/integrations/packages/{packageId}/releases/accept
```

** Accept a preview candidate of this integration after checking
it. Without `version` the version of the latest registered
deployment is accepted; without `rc` its newest candidate
round. Only the integration's vendor can accept, and only a
candidate in preview mode. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |
| rc | integer | Release round to accept. Defaults to the newest candidate round of the version. |  |
| version | string | Version to accept. Defaults to the version of the latest registered deployment. |  |


```http request
POST https://api.revenexx.com/v1/integrations/packages/{packageId}/releases/rebuild
```

** Rebuild the source a release of this integration was built
from, so its release gates run again and a new release round
opens. Picks the newest deployment whose manifest names this
version; `commit` narrows it to that commit. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| packageId | string | **Required** Node package ID. |  |
| commit | string | Commit SHA the round recorded (7 to 64 hex characters). Optional. |  |
| version | string | Version to rebuild. |  |


```http request
GET https://api.revenexx.com/v1/integrations/runs
```

** Newest first, across every workflow the tenant owns, and optionally in
another order — by when a run started, or by how long it took. Optionally
narrowed by outcome, by the kind of trigger that
started the run, by workflow, and by a time window; the filters narrow
together, and the order applies to what they left.

The rows are leaner than the per-workflow list's: a run's `result` and
captured trigger payload are not included, because they can run to
megabytes each. Read them from `GET /workflows/{workflowId}/runs/{runId}`.

No total is reported. `GET /v1/runs/summary` answers "how many", and
answers it under the same narrowing — a page cannot, and pretending
otherwise is what made clients read every page to count. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| status | array | Restrict to runs in these statuses. One value, or several comma-separated (pending, running, completed, failed, cancelled, terminated). |  |
| workflow_id | integer | Restrict to runs of one workflow. A workflow of another tenant is rejected. Must be at least 1. |  |
| since | string | Only runs created at or after this instant. Must be a valid date. |  |
| until | string | Only runs created at or before this instant. Must not precede `since`. Must be a valid date. Must be a date after or equal to <code>since</code>. |  |
| page | integer | Page number to retrieve (1-based). Defaults to 1. Must be at least 1. |  |
| per_page | integer | Runs per page. Clamped to the configured maximum (100) rather than rejected. |  |
| trigger_type | string | Restrict to runs started by this kind of trigger (manual, schedule, webhook, event). |  |
| search | string | optional Narrow to runs of workflows whose name contains this text (case-insensitive). |  |
| sort | string | Which order to read the list in (created_at, started_at, duration). Defaults to `created_at`. `duration` is the time between a run starting and finishing. A run the chosen column cannot describe — one that never started, or one still running — is listed last whichever direction is asked for. Ordering is always broken by the run id, so paging never repeats or loses a row. |  |
| direction | string | Which way to read the order: `desc` (the default) or `asc`. |  |


```http request
GET https://api.revenexx.com/v1/integrations/runs/latest-per-workflow
```

** One row per workflow that has ever run — its most recent run — newest
workflow first. Workflows that have never run are absent rather than
present-and-empty.

Its own endpoint because it is a different question from the feed, not a
page of it. `specs/workflows.md` AC-4 promises a row says how its workflow
last ran, and that a workflow which never ran claims no outcome at all —
so reading it off the first page of the tenant's runs would make a
workflow whose last run happens to be older than a hundred others claim it
had never run, which is the mirror of the lie that criterion forbids.

Unpaged: there is at most one row per workflow, the same bound
`GET /v1/workflows` already lives with. **


```http request
GET https://api.revenexx.com/v1/integrations/runs/summary
```

** How many runs the tenant has, broken down by outcome, under exactly the
narrowing `GET /v1/runs` accepts — so a figure and the list beside it can
never disagree.

Separate from the list on purpose. Coupling "how many" to "which page" is
what made clients read every page to count, and a tenant-wide COUNT on a
list that refreshes itself every few seconds is the most expensive query
this surface could ask for. Asked on its own, it can be asked less often.

Every status is present, zeros included. An absent key would leave "none
of those" and "not loaded" reading alike, which is the confusion these
figures exist to remove. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| status | array | Restrict to runs in these statuses. One value, or several comma-separated (pending, running, completed, failed, cancelled, terminated). |  |
| workflow_id | integer | Restrict to runs of one workflow. A workflow of another tenant is rejected. Must be at least 1. |  |
| since | string | Only runs created at or after this instant. Must be a valid date. |  |
| until | string | Only runs created at or before this instant. Must not precede `since`. Must be a valid date. Must be a date after or equal to <code>since</code>. |  |
| page | integer | Page number to retrieve (1-based). Defaults to 1. Must be at least 1. |  |
| per_page | integer | Runs per page. Clamped to the configured maximum (100) rather than rejected. |  |
| trigger_type | string | Restrict to runs started by this kind of trigger (manual, schedule, webhook, event). |  |
| search | string | Restrict to runs whose workflow's name contains this text (case-insensitive). Must not be greater than 200 characters. |  |
| sort | string | Which order to read the list in (created_at, started_at, duration). Defaults to `created_at`. `duration` is the time between a run starting and finishing. A run the chosen column cannot describe — one that never started, or one still running — is listed last whichever direction is asked for. Ordering is always broken by the run id, so paging never repeats or loses a row. |  |
| direction | string | Which way to read the order: `desc` (the default) or `asc`. |  |


```http request
GET https://api.revenexx.com/v1/integrations/schedules
```

** Every `schedule` trigger across every workflow, and nothing else — a
webhook or a manual trigger is not a schedule and is not listed.

Served whole rather than paged, like the tenant's workflows and
credentials: there is one row per schedule, the page that shows them
narrows and sorts them in the browser, and a count of what is live is only
true if it covers all of them. `meta` therefore describes the whole
tenant, not a page. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Restrict to live (`true`) or paused (`false`) schedules. |  |
| timezone | string | Restrict to schedules that run in this timezone. Matches the effective zone, so the platform default also matches schedules that carry none. The zones actually in use are reported as `meta.timezones`. |  |
| next_fire_count | integer | How many upcoming firings each schedule reports (1–10). Defaults to 1. Must be at least 1. Must not be greater than 10. |  |


```http request
GET https://api.revenexx.com/v1/integrations/secrets
```

** Returns the alphabetically sorted secrets of the current tenant in `data` —
key plus timestamps, never the value. `updated_at` is when the value was
last written, which is what "when was this last rotated" asks for;
overwriting a secret with the same plaintext still counts as a write.

Replaces the earlier `{"keys": [...]}` envelope. Every consumer of this
endpoint is first-party and reads `data`. **


```http request
POST https://api.revenexx.com/v1/integrations/secrets
```

** Upserts a secret value for the given key within the current tenant.
Returns 201 on creation, 200 on update. The value is never echoed back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | Env-style key, must match `^[A-Z0-9_]+$`. |  |
| value | string | The secret value. |  |


```http request
DELETE https://api.revenexx.com/v1/integrations/secrets/{key}
```

** Removes the secret identified by `{key}` for the current tenant. The
lookup is explicitly scoped to the current tenant, so a key belonging
to another tenant — or one that does not exist at all — yields a 404
without leaking existence either way. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The secret key to update. |  |


```http request
PATCH https://api.revenexx.com/v1/integrations/secrets/{key}
```

** Replaces the value of an existing secret. The key is immutable — create
a new secret and delete the old one if you need to rename a key. Returns
404 if the key does not exist for the current tenant. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The secret key to update. |  |
| value | string | The new secret value. |  |


```http request
GET https://api.revenexx.com/v1/integrations/templates
```

** Returns the latest registered version of each template, without the
(heavy) embedded workflow `definition` blob — that ships on `show`, or here
with `include=definition`.

`include=definition` returns each template in the same shape `show` does,
so a gallery can read the definitions behind several cards in one request
instead of one request per card. It has to name the templates it wants via
`slugs`: the definitions are the heavy part, and a batch over the whole
catalogue is the very answer this exists to avoid. A slug nobody published
is left out rather than refused, and an empty `slugs` is an empty answer. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| include | string | Add each template's `blob_version`, `definition` and `triggers`, exactly as `show` returns them. Only `definition` is accepted, and only together with `slugs`. |  |
| slugs | string | Comma-separated namespaced slugs to narrow the list to, at most 100. Required with `include=definition`; an empty value asks for nothing and answers an empty list. |  |
| include_body | string |  |  |
| slugs_body | string | `present_with` rather than `required_with`: asking for definitions
has to say which templates they belong to, while `slugs=` — what a
client building `slugs=${cards.join(',')}` sends for an empty
gallery — asks for nothing and gets an empty list, not a 422. |  |


```http request
GET https://api.revenexx.com/v1/integrations/templates/{slug}
```

** Returns the latest registered version of the template identified by its
namespaced slug, including the embedded workflow `definition` used to
instantiate a new workflow. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | **Required** Namespaced template slug. |  |


```http request
POST https://api.revenexx.com/v1/integrations/templates/{slug}/instantiate
```

** Creates a new workflow (and its triggers) for the current tenant from the
template's blueprint. Trigger handles are regenerated so repeated installs
never collide; the workflow and all triggers start inactive. Returns the
created workflow. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | **Required** Namespaced template slug. |  |
| credential_bindings | array | Must be a valid UUID. |  |
| name | string | Optional workflow name override; defaults to the template name. Must not be greater than 255 characters. |  |


```http request
GET https://api.revenexx.com/v1/integrations/templates/{slug}/requirements
```

** Lists the credential types and secret keys the template's workflow
references, cross-referenced against the current tenant (how many
credential instances already exist, whether each secret key is stored) so
an install UI can have the user provision what is missing first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | **Required** Namespaced template slug. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows
```

** Returns the workflows owned by the current tenant, ordered by name. **


```http request
POST https://api.revenexx.com/v1/integrations/workflows
```

** Persists a new workflow under the current tenant. The `name` must be
unique within the tenant. The `blob` is validated against the schema
registered for the supplied `blob_definition_version`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Whether the workflow is active. Defaults to true when omitted. |  |
| blob | object | The workflow definition payload. Must match the schema for the supplied version. |  |
| blob_definition_version | string | Identifier of the blob schema version. See `GET /v1/schemas/workflow`. |  |
| description | string | Optional free-text description. |  |
| execution_mode | string | Execution policy for run mode resolution. One of: async_only, sync_only, caller_decides. Defaults to async_only. |  |
| name | string | Human-readable workflow name (unique per tenant). Must not be greater than 255 characters. |  |
| triggers | array | Optional set of trigger rows to sync alongside the workflow. |  |


```http request
DELETE https://api.revenexx.com/v1/integrations/workflows/{id}
```

** Removes the workflow identified by `{id}` for the current tenant.
Associated history rows are removed via cascade. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The workflow id. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows/{id}
```

** Returns a single workflow by id within the current tenant. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The workflow id. |  |


```http request
PUT https://api.revenexx.com/v1/integrations/workflows/{id}
```

** Performs a full-replace update of the workflow with the given id. All
domain fields are required. The `revision` counter is incremented
exactly when the supplied `blob` differs from the stored one, in which
case the previous revision is snapshotted into the workflow history. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The workflow id. |  |
| active | boolean | Whether the workflow is active. |  |
| blob | object | The workflow definition payload. Must match the schema for the supplied version. |  |
| blob_definition_version | string | Identifier of the blob schema version. See `GET /v1/schemas/workflow`. |  |
| description | string | Optional free-text description. |  |
| execution_mode | string | Execution policy for run mode resolution. One of: async_only, sync_only, caller_decides. |  |
| name | string | Human-readable workflow name (unique per tenant). Must not be greater than 255 characters. |  |
| triggers | array | Optional set of trigger rows to sync alongside the workflow. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows/{workflowId}/dead-letters
```

** Newest first. Only firings for the addressed workflow, scoped to the
authenticated tenant. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| page | integer | Page number to retrieve (1-based). Defaults to 1. Must be at least 1. |  |
| per_page | integer | Number of dead letters per page (1–100). Defaults to 25. Must be at least 1. Must not be greater than 100. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs
```

** Returns all runs for the workflow, newest first unless another order is
asked for — by when a run started, or by how long it took. The orders and
their names are the tenant-wide feed's (`GET /v1/runs`), and so is
`trigger_type`: the kind of trigger that started a run, null when that
trigger has since been deleted or the run predates it being recorded.
It narrows by outcome and by trigger kind with the feed's parameters too,
and the total counts what the narrowing leaves. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| page | integer | Page number to retrieve (1-based). Defaults to 1. Must be at least 1. |  |
| per_page | integer | Number of runs per page (1–100). Defaults to 25. Must be at least 1. Must not be greater than 100. |  |
| status | array | Restrict to runs in these statuses. One value, or several comma-separated (pending, running, completed, failed, cancelled, terminated). |  |
| trigger_type | string | Restrict to runs started by this kind of trigger (manual, schedule, webhook, event). |  |
| sort | string | Which order to read the list in (created_at, started_at, duration). Defaults to `created_at`. `duration` is the time between a run starting and finishing. A run the chosen column cannot describe — one that never started, or one still running — is listed last whichever direction is asked for. Ordering is always broken by the run id, so paging never repeats or loses a row. |  |
| direction | string | Which way to read the order: `desc` (the default) or `asc`. |  |
| workflow_id_query | string | Not accepted here: the path already names the workflow. A request that sends a value is refused with 422. |  |
| since | string | Not accepted here. A request that sends a value is refused with 422. To narrow by time, use the tenant-wide run list and set its `workflow_id`. |  |
| until | string | Not accepted here. A request that sends a value is refused with 422. To narrow by time, use the tenant-wide run list and set its `workflow_id`. |  |
| search | string | Not accepted here. A request that sends a value is refused with 422. The tenant-wide run list searches by workflow name. |  |


```http request
POST https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs
```

** Execution behavior depends on workflow `execution_mode` and optional
request `mode`:

- Async: starts the run and returns HTTP 202 with status `running`.
- Sync: waits for worker completion and returns HTTP 200/422/504/503
  with the final outcome.

For `caller_decides`, omitting `mode` defaults to async execution. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| mode | string | optional Requested run mode. Allowed: `sync`, `async`. Resolution depends on workflow execution_mode policy. |  |
| trigger_handle | string | UUID handle of the trigger to run as. Optional; defaults to the workflow's manual trigger. Must be a valid UUID. |  |
| trigger_payload | object | optional Arbitrary trigger payload forwarded to the workflow. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs/{runId}
```

** Returns the current state of a workflow run. If the run is still
in progress, the worker is polled for the latest Temporal status. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| runId | string | **Required** The run id. |  |


```http request
POST https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs/{runId}/cancel
```

** Requests graceful cancellation of a still-running run: Temporal delivers a
cancellation signal to the workflow, which may run cleanup before closing.
The run stays `running` until the next status reconcile flips it to
`cancelled`, so this returns HTTP 202. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| runId | string | **Required** The run id. |  |
| reason | string | Optional human-readable reason recorded on the Temporal execution and in the audit trail. Must not be greater than 255 characters. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs/{runId}/details
```

** Returns the execution description (status, timing, history length,
parent linkage) via {@see WorkflowExecutionInspector}. The inspector
transparently routes between a live Temporal call and the local
snapshot taken when the run reached a terminal status; the response
carries a `source` field of `"temporal"` or `"snapshot"` so clients
know which view they are seeing. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| runId | string | **Required** The run id. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs/{runId}/history
```

** Returns one page of history events via {@see WorkflowExecutionInspector}.
Like the details endpoint, the response is hybrid-routed and carries
a `source` field. The `next_page_token` is opaque (source-tagged with
`tmp:` or `snp:`); pass it verbatim to the next call. Note that
switching sources mid-pagination resets to page 1 (the response's
`source` will change), which the client should treat as a fresh
pagination. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| runId | string | **Required** The run id. |  |
| page_token | string | Opaque continuation token returned by the previous page. Omit for the first page. Must not be greater than 8192 characters. |  |
| page_size | integer | Maximum number of history events per page (1–1000). Defaults to the server-configured value. Must be at least 1. Must not be greater than 1000. |  |


```http request
POST https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs/{runId}/resume
```

** Resets the underlying Temporal execution to the workflow-task boundary
before the failed step and re-drives it: already-completed steps keep
their results, the failed step and everything downstream re-execute. The
resumed run is tracked as a new run linked via `resumed_from_run_id`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| runId | string | **Required** The id of the failed run to resume. |  |
| reason | string | Optional human-readable reason recorded on the Temporal execution and in the audit trail. Must not be greater than 255 characters. |  |


```http request
POST https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs/{runId}/retry
```

** Starts a fresh run from the inputs (trigger payload + trigger handle) of
an existing run, linking the new run to its source via
`retried_from_run_id`. The source run may be in any state; the re-run
always executes against the workflow's currently-built bundle and runs
asynchronously. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| runId | string | **Required** The id of the run to re-run. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs/{runId}/stack-trace
```

** Issues the built-in `__stack_trace` query against the workflow worker
and returns the formatted stack trace as plain text. Only meaningful
while the run is still executing; terminal runs return 409.

This is where the *workflow* is suspended, not where a step failed. For
the latter, a failed step's `error.frames` on the steps endpoint names
the line the node's author wrote. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| runId | string | **Required** The run id. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs/{runId}/steps
```

** Projects the run's flat Temporal history into an ordered list of node
executions (one per scheduling, so a looped node yields one step per
iteration) for the step-through replay inspector: per node the status,
timing, duration, decoded input/config/output and any error. Like the
history endpoint the response is hybrid-routed and carries a `source`
field (`snapshot` for terminal snapshotted runs, `temporal` for live
reads). Node ids match the workflow blob's canvas node ids.

A failed step's `error` carries the failure's `code` (as `type`) and a
bounded `message`, and never a stack trace. Where the failure came from
a node's own code it also carries `frames`: the author's file relative
to the package it belongs to, a 1-based line and column, and the
function name where one was recorded, innermost first. Only frames
inside a node package appear. `frames` is absent where the failure
produced none, or where the artifact the run executed has no source map
stored — which is the case for every run recorded before this existed.

A step skipped because a branch of a split delivered nothing — a dead
end, after which the merger closing that split and every step behind it
do not run — comes back as an entry of its own after the steps that ran:
`status` `skipped`, `skip_reason` `dead_end`, `dead_end_branch` the
1-based position of the dead branch among the connections leaving the
splitter port, `dead_end_splitter` that port as `{node_id, port}` (the
node id may be a trigger handle), and every other field null. Such an
entry names a node of the workflow as the run executed it, with that
node's slug from then (a node deleted or renamed since keeps its entry),
never one that also ran in the same run, and appears once the run has
completed; runs recorded before this existed have none. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| runId | string | **Required** The run id. |  |
| include_payloads | string | Whether to decode and include each step's input/config/output payloads. Defaults to true. |  |


```http request
POST https://api.revenexx.com/v1/integrations/workflows/{workflowId}/runs/{runId}/terminate
```

** Forcefully terminates a still-running run with no cleanup and flips it to
`terminated` immediately. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| runId | string | **Required** The run id. |  |
| reason | string | Optional human-readable reason recorded on the Temporal execution and in the audit trail. Must not be greater than 255 characters. |  |


```http request
GET https://api.revenexx.com/v1/integrations/workflows/{workflowId}/triggers
```

** List triggers for a workflow **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| next_fire_count | integer | optional How many upcoming firings each schedule reports (1–10). Defaults to 1. |  |


```http request
POST https://api.revenexx.com/v1/integrations/workflows/{workflowId}/triggers
```

** Create a trigger **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| active | boolean | Whether the trigger is enabled. Defaults to true. |  |
| config | object | Per-type trigger configuration. Fields depend on `type`: webhook → `method` (required HTTP method), optional `public` (expose via the inbound ingress, ADR-0066 — provisioning returns `inbound_secret` once), `authProfile` (ingress verification profile: none|token|basic|hmac-generic|stripe|standard-webhooks; default token) and `authConfig`, whose keys belong to the chosen profile (token: header, prefix; basic: username; hmac-generic: header, prefix, algorithm sha256|sha512, encoding hex|base64; none, stripe, standard-webhooks: none; mode enforce|annotate for all of them) — a key another profile owns is rejected. `secretRef` is deprecated — superseded by authProfile/authConfig; still accepted, and still read when a workflow template declares its required secrets, but it verifies nothing on the inbound path. schedule → `cron` (required) and optional `timezone` (IANA); manual → none. |  |
| handle | string | Stable UUID referenced by the workflow blob edges. Must be unique per tenant. Must be a valid UUID. |  |
| name | string | Optional human-readable label. |  |
| type | string | Trigger entry-point type. |  |


```http request
POST https://api.revenexx.com/v1/integrations/workflows/{workflowId}/triggers/{triggerHandle}/rotate-secret
```

** Generates a fresh ingest secret on the trigger's ingress endpoint. The
previous secret stops working immediately. Only available for webhook
triggers that are exposed via the inbound ingress (`config.public`). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| triggerHandle | string | **Required** The trigger's UUID handle. |  |


```http request
DELETE https://api.revenexx.com/v1/integrations/workflows/{workflowId}/triggers/{triggerId}
```

** Delete a trigger **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| triggerId | string | **Required** The trigger id. |  |


```http request
PUT https://api.revenexx.com/v1/integrations/workflows/{workflowId}/triggers/{triggerId}
```

** Update a trigger **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| workflowId | string | **Required** The workflow id. |  |
| triggerId | string | **Required** The trigger id. |  |
| active | boolean | Whether the trigger is enabled. |  |
| config | object | Per-type trigger configuration. Fields depend on `type`: webhook → `method` (required HTTP method), optional `public` (expose via the inbound ingress, ADR-0066 — provisioning returns `inbound_secret` once), `authProfile` (ingress verification profile: none|token|basic|hmac-generic|stripe|standard-webhooks; default token) and `authConfig`, whose keys belong to the chosen profile (token: header, prefix; basic: username; hmac-generic: header, prefix, algorithm sha256|sha512, encoding hex|base64; none, stripe, standard-webhooks: none; mode enforce|annotate for all of them) — a key another profile owns is rejected. `secretRef` is deprecated — superseded by authProfile/authConfig; still accepted, and still read when a workflow template declares its required secrets, but it verifies nothing on the inbound path. schedule → `cron` (required) and optional `timezone` (IANA); manual → none. |  |
| name | string | Optional human-readable label. |  |
| type | string | Trigger entry-point type. |  |

