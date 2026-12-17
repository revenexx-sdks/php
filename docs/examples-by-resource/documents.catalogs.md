# documents.catalogs

## documents-catalog-profiles-list

List the catalogue profiles

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogProfilesList();
```

## documents-catalog-profiles-create

Add a catalogue profile

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogProfilesCreate(
    patterns: [
        '### ### ##'
    ],
    title: 'Standardkataloge',
    isDefault: true, // optional
    idempotencyKey: '' // optional
);```

## documents-catalog-profiles-delete

Delete a catalogue profile

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogProfilesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## documents-catalog-profiles-update

Edit a catalogue profile

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogProfilesUpdate(
    id: '',
    isDefault: true, // optional
    patterns: [
        '### ### ##'
    ], // optional
    title: 'Standardkataloge', // optional
    idempotencyKey: '' // optional
);```

## documents-catalogs-list

List the catalogues

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;
use Revenexx\Enums\Audience;
use Revenexx\Enums\CatalogTrashedMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsList(
    slug: 'sortimentskatalog', // optional
    section: 'Hauptkataloge', // optional
    audience: Audience::CUSTOMER(), // optional
    trashed: CatalogTrashedMode::EXCLUDE(), // optional
    limit: 50, // optional
    offset: 0 // optional
);```

## documents-catalogs-create

Create a catalogue

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;
use Revenexx\Enums\CatalogAccess;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsCreate(
    title: 'Sortimentskatalog 2027',
    access: CatalogAccess::PUBLIC(), // optional
    active: true, // optional
    customerGroups: [
        'elektrohandwerk'
    ], // optional
    description: 'Das ganze Sortiment auf 596 Seiten', // optional
    metadata: [
        'campaign' => 'winter'
    ], // optional
    position: 10, // optional
    printOrderSku: '99900000', // optional
    profileId: '', // optional
    section: 'Hauptkataloge', // optional
    slug: 'sortimentskatalog', // optional
    validFrom: '2026-11-01', // optional
    validUntil: '2026-12-26', // optional
    idempotencyKey: '' // optional
);```

## documents-catalogs-by-sku

Find the catalogues an article is printed in

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;
use Revenexx\Enums\Audience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsBySku(
    sku: '08834500',
    audience: Audience::CUSTOMER() // optional
);```

## documents-catalogs-empty-trash

Delete every catalogue in the trash for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsEmptyTrash(
    data: [],
    idempotencyKey: '' // optional
);```

## documents-catalogs-purge

Delete for good the catalogues that outlived the trash retention

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsPurge(
    data: [],
    idempotencyKey: '' // optional
);```

## documents-catalogs-delete

Move a catalogue to the trash, or delete a trashed one for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## documents-catalogs-get

Read one catalogue

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;
use Revenexx\Enums\Audience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsGet(
    id: '',
    audience: Audience::CUSTOMER() // optional
);```

## documents-catalogs-update

Edit a catalogue

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;
use Revenexx\Enums\CatalogAccess;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsUpdate(
    id: '',
    access: CatalogAccess::PUBLIC(), // optional
    active: true, // optional
    customerGroups: [
        'elektrohandwerk'
    ], // optional
    description: 'Das ganze Sortiment auf 596 Seiten', // optional
    metadata: [
        'campaign' => 'winter'
    ], // optional
    position: 10, // optional
    printOrderSku: '99900000', // optional
    profileId: '', // optional
    section: 'Hauptkataloge', // optional
    slug: 'sortimentskatalog', // optional
    title: 'Sortimentskatalog 2027', // optional
    validFrom: '2026-11-01', // optional
    validUntil: '2026-12-26', // optional
    idempotencyKey: '' // optional
);```

## documents-catalogs-link

Get the address a viewer reads a catalogue from

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;
use Revenexx\Enums\Audience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsLink(
    id: '',
    audience: Audience::CUSTOMER(), // optional
    versionId: '', // optional
    idempotencyKey: '' // optional
);```

## documents-catalogs-marks

Read the articles on pages of a catalogue

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;
use Revenexx\Enums\Audience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsMarks(
    id: '',
    pages: '50-51',
    audience: Audience::CUSTOMER() // optional
);```

## documents-catalogs-restore

Take a catalogue back out of the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## documents-catalog-versions-list

List the versions of a catalogue

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogVersionsList(
    id: ''
);```

## documents-catalog-versions-create

Add a file to a catalogue as its next version

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogVersionsCreate(
    id: '',
    storageAssetId: 'ast_01K7Q2M4X8V6',
    idempotencyKey: '' // optional
);```

## documents-catalog-pages-list

List what was found on the pages of a version

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogPagesList(
    id: '',
    versionId: ''
);```

## documents-catalog-pages-get

Read every mark on one page of a version

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogPagesGet(
    id: '',
    versionId: '',
    page: 50
);```

## documents-catalog-pages-update

Correct the marks on one page of a version

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogPagesUpdate(
    id: '',
    versionId: '',
    page: 50,
    marks: [],
    idempotencyKey: '' // optional
);```

## documents-catalog-versions-publish

Publish a version of a catalogue

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogVersionsPublish(
    id: '',
    versionId: '',
    data: [],
    idempotencyKey: '' // optional
);```

## documents-catalog-versions-recognize

Look for the article numbers in a version again

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogVersionsRecognize(
    id: '',
    versionId: '',
    data: [],
    idempotencyKey: '' // optional
);```
