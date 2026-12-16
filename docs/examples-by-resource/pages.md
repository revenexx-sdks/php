# pages

## pages-library-list

Search the reusable-block library

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesLibraryList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    bundles: 'hero,teaser', // optional
    text: 'hero' // optional
);```

## pages-library-delete

Soft-delete a library item

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesLibraryDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## pages-library-get

Read one library item

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesLibraryGet(
    id: ''
);```

## pages-library-update

Update a library item

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesLibraryUpdate(
    id: '',
    actor: [], // optional
    bundle: 'teaser', // optional
    label: 'Newsletter teaser', // optional
    metadata: [], // optional
    tree: [], // optional
    idempotencyKey: '' // optional
);```

## pages-menus-list

List navigation menus

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesMenusList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    site: PageSite::SHOP() // optional
);```

## pages-menus-upsert

Create or replace a menu by key

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesMenusUpsert(
    label: 'Main navigation',
    menuKey: 'main',
    actor: [], // optional
    items: [], // optional
    site: PageSite::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## pages-menus-delete

Soft-delete a menu

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesMenusDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## pages-menus-get

Read one menu by id

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesMenusGet(
    id: ''
);```

## pages-menus-update

Update a menu's label and items

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\Site;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesMenusUpdate(
    id: '',
    actor: [], // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    createdBy: '', // optional
    deletedAt: '2026-01-01T12:00:00Z', // optional
    idBody: '', // optional
    items: [], // optional
    label: 'Main navigation', // optional
    menuKey: 'main', // optional
    metadata: [], // optional
    purgeAt: '2026-01-01T12:00:00Z', // optional
    purgeBlockedReason: 'this record is still referenced by other records', // optional
    tenantId: '', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    site: Site::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## pages-pages-list

List pages

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageStatus;
use Revenexx\Enums\Deleted;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    bundle: 'standard', // optional
    status: PageStatus::DRAFT(), // optional
    q: 'contact', // optional
    deleted: Deleted::ONLY(), // optional
    site: PageSite::SHOP() // optional
);```

## pages-pages-create

Create a page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesCreate(
    title: 'About us',
    actor: [], // optional
    bundle: 'standard', // optional
    hostOptions: [], // optional
    meta: [], // optional
    route: '/cart', // optional
    slug: 'about-us', // optional
    sourceLanguage: 'de', // optional
    templateId: '', // optional
    site: PageSite::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## pages-pages-bundles

List the page types in use

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\Deleted;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesBundles(
    limit: 1, // optional
    offset: 1, // optional
    deleted: Deleted::ONLY(), // optional
    site: PageSite::SHOP() // optional
);```

## pages-pages-publish-source-translations

Publish the source language of live pages

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesPublishSourceTranslations(
    actor: [], // optional
    dryRun: true, // optional
    idempotencyKey: '' // optional
);```

## pages-pages-trash-empty

Empty the page trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesTrashEmpty(
    actor: [], // optional
    idempotencyKey: '' // optional
);```

## pages-pages-delete

Soft-delete a page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## pages-pages-get

Read one page by id

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesGet(
    id: ''
);```

## pages-pages-update

Update page metadata

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageStatus;
use Revenexx\Enums\Site;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesUpdate(
    id: '',
    actor: [], // optional
    analyzeIgnored: [], // optional
    bundle: 'standard', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    createdBy: '', // optional
    deletedAt: '2026-01-01T12:00:00Z', // optional
    hostOptions: [], // optional
    idBody: '', // optional
    meta: [], // optional
    publishedRevisionId: '', // optional
    purgeAt: '2026-01-01T12:00:00Z', // optional
    purgeBlockedReason: 'this record is still referenced by other records', // optional
    route: '/cart', // optional
    searchText: 'About us
about-us', // optional
    slug: 'about-us', // optional
    sourceLanguage: 'de', // optional
    status: PageStatus::DRAFT(), // optional
    tenantId: '', // optional
    title: 'About us', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    updatedBy: '', // optional
    site: Site::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## pages-pages-duplicate

Duplicate a page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesDuplicate(
    id: '',
    actor: [], // optional
    slug: 'about-us-2', // optional
    title: 'About us (copy)', // optional
    idempotencyKey: '' // optional
);```

## pages-pages-purge

Delete a page in the trash for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesPurge(
    id: '',
    actor: [], // optional
    idempotencyKey: '' // optional
);```

## pages-pages-restore

Restore a soft-deleted page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## pages-pages-revisions

List a page's publish history

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesRevisions(
    id: '',
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    label: 'Autumn campaign', // optional
    createdBy: '', // optional
    createdByName: '', // optional
    createdAt: '' // optional
);```

## pages-popups-list

List pop-ups

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPopupsList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    campaignRef: '' // optional
);```

## pages-popups-create

Create a pop-up

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPopupsCreate(
    label: 'Newsletter-Anmeldung Herbst',
    actor: [], // optional
    campaignRef: '', // optional
    metadata: [], // optional
    popup: [], // optional
    tree: [], // optional
    idempotencyKey: '' // optional
);```

## pages-popups-update

Change a pop-up

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPopupsUpdate(
    id: '',
    actor: [], // optional
    campaignRef: '', // optional
    label: 'Newsletter-Anmeldung Winter', // optional
    metadata: [], // optional
    popup: [], // optional
    tree: [], // optional
    idempotencyKey: '' // optional
);```

## pages-seed

Seed a theme's default content

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PagesSeedMode;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesSeed(
    actor: [], // optional
    library: [], // optional
    menus: [], // optional
    mode: PagesSeedMode::FILL(), // optional
    pages: [], // optional
    settings: [], // optional
    site: PageSite::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## pages-settings-site-list

List site settings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesSettingsSiteList(
    site: PageSite::SHOP() // optional
);```

## pages-settings-site-delete

Remove a site setting

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesSettingsSiteDelete(
    key: '',
    site: PageSite::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## pages-settings-site-get

Read one site setting

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesSettingsSiteGet(
    key: '',
    site: PageSite::SHOP() // optional
);```

## pages-settings-site-put

Set a site setting

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesSettingsSitePut(
    key: '',
    value: null,
    actor: [], // optional
    site: PageSite::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## pages-template-assignments-list

List template assignments

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesTemplateAssignmentsList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    resourceType: 'product', // optional
    pageSlug: 'product-detail' // optional
);```

## pages-template-assignments-delete

Remove a template assignment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesTemplateAssignmentsDelete(
    resourceType: '',
    resourceId: '',
    idempotencyKey: '' // optional
);```

## pages-template-assignments-put

Assign a template page to a record

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesTemplateAssignmentsPut(
    resourceType: '',
    resourceId: '',
    pageSlug: 'product-detail',
    actor: [], // optional
    idempotencyKey: '' // optional
);```

## pages-templates-list

List block templates

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesTemplatesList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    label: 'Hero with two teasers', // optional
    description: 'Full-width hero followed by a two-column teaser row.', // optional
    pageBundle: 'standard', // optional
    fieldName: 'content', // optional
    isDefault: true, // optional
    isPageDefault: true, // optional
    createdBy: '', // optional
    createdAt: '', // optional
    updatedAt: '' // optional
);```

## pages-templates-delete

Delete a template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesTemplatesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## pages-templates-get

Read one template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesTemplatesGet(
    id: ''
);```

## pages-templates-patch

Patch a template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesTemplatesPatch(
    id: '',
    actor: [], // optional
    description: 'Full-width hero followed by a two-column teaser row.', // optional
    fieldName: 'content', // optional
    isDefault: true, // optional
    isPageDefault: true, // optional
    label: 'Hero with two teasers', // optional
    pageBundle: 'standard', // optional
    tree: [], // optional
    idempotencyKey: '' // optional
);```

## pages-templates-update

Update a template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesTemplatesUpdate(
    id: '',
    actor: [], // optional
    description: 'Full-width hero followed by a two-column teaser row.', // optional
    fieldName: 'content', // optional
    isDefault: true, // optional
    isPageDefault: true, // optional
    label: 'Hero with two teasers', // optional
    pageBundle: 'standard', // optional
    tree: [], // optional
    idempotencyKey: '' // optional
);```

## pages-vocabularies-list

List vocabularies

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesVocabulariesList();
```

## pages-vocabularies-get

Read one vocabulary

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PagesVocabulariesGetName;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesVocabulariesGet(
    name: PagesVocabulariesGetName::EDITSTATESTATUSES()
);```
