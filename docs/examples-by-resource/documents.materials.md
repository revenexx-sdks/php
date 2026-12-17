# documents.materials

## documents-material-categories-list

List the material categories this merchant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;
use Revenexx\Enums\Tone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialCategoriesList(
    id: '', // optional
    code: 'price_lists', // optional
    title: 'Price lists', // optional
    description: 'Current net and gross price lists.', // optional
    isDefault: true, // optional
    active: true, // optional
    tone: Tone::NEUTRAL(), // optional
    position: 0, // optional
    isSystem: true, // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```

## documents-material-categories-create

Add a material category of your own

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;
use Revenexx\Enums\MaterialCategoryTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialCategoriesCreate(
    code: 'price_lists',
    title: 'Price lists',
    active: true, // optional
    description: 'Current net and gross price lists.', // optional
    descriptions: [
        'de' => 'Aktuelle Preislisten.',
        'en' => 'Current price lists.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Preislisten',
        'en' => 'Price lists'
    ], // optional
    position: 0, // optional
    tone: MaterialCategoryTone::INFO(), // optional
    idempotencyKey: '' // optional
);```

## documents-material-categories-delete

Remove one material category

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialCategoriesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## documents-material-categories-get

Read one material category

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialCategoriesGet(
    id: ''
);```

## documents-material-categories-update

Edit one material category

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;
use Revenexx\Enums\MaterialCategoryTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialCategoriesUpdate(
    id: '',
    active: true, // optional
    code: 'price_lists', // optional
    description: 'Current net and gross price lists.', // optional
    descriptions: [
        'de' => 'Aktuelle Preislisten.',
        'en' => 'Current price lists.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Preislisten',
        'en' => 'Price lists'
    ], // optional
    position: 0, // optional
    title: 'Price lists', // optional
    tone: MaterialCategoryTone::INFO(), // optional
    idempotencyKey: '' // optional
);```

## documents-material-categories-make-default

Make one material category the default

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialCategoriesMakeDefault(
    id: '',
    idempotencyKey: '' // optional
);```

## documents-material-shares-list

List the shares of sales material — a sales user their own

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialSharesList(
    materialId: '', // optional
    organizationId: '', // optional
    limit: 50, // optional
    offset: 0 // optional
);```

## documents-material-shares-open

Open a share for the customer who followed its link

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialSharesOpen(
    token: 'q3Xv2Lr9TzB7cWm1Ka0pYe5uJ8fHd4Ns6Gi1Ro2Ex0A',
    idempotencyKey: '' // optional
);```

## documents-material-shares-revoke

Withdraw one share

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialSharesRevoke(
    id: '',
    idempotencyKey: '' // optional
);```

## documents-materials-list

List the sales material — searched, filtered, current only for a sales user

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;
use Revenexx\Enums\MaterialTrashedMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsList(
    q: 'preisliste', // optional
    category: 'price_lists', // optional
    tag: 'industry', // optional
    language: 'de', // optional
    changedSince: '2027-01-01T00:00:00Z', // optional
    trashed: MaterialTrashedMode::EXCLUDE(), // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```

## documents-materials-create

Record one item of sales material, or update the one its source already filed

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;
use Revenexx\Enums\MaterialSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsCreate(
    category: 'price_lists',
    filename: 'Preisliste-Industrie-2027.pdf',
    title: 'Preisliste Industrie 2027',
    byteSize: 2457600, // optional
    contentType: 'application/pdf', // optional
    description: 'Net prices for industrial customers, valid from January.', // optional
    externalId: 'NC-4711', // optional
    externalRefs: [
        'archive' => 'ARC-2026-99817',
        'business-central' => 'BC-INV-000412'
    ], // optional
    externalUrl: 'https://files.example.test/material/katalog-2027.pdf', // optional
    language: 'de', // optional
    metadata: [
        'erp_series' => 'RE'
    ], // optional
    pageCount: 24, // optional
    pinnedDefault: true, // optional
    productRefs: [
        'SKU-100245',
        'SKU-100246'
    ], // optional
    shareable: true, // optional
    source: MaterialSource::STORAGE(), // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'Belegart' => 'Rechnung'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-09-28T05:45:00.000Z', // optional
    storageAssetId: 'ast_3c91e07b5a', // optional
    tags: [
        'industry',
        'net-prices'
    ], // optional
    validFrom: '2027-01-01', // optional
    validUntil: '2027-12-31', // optional
    idempotencyKey: '' // optional
);```

## documents-materials-empty-trash

Delete every item of sales material in the trash for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsEmptyTrash(
    data: [],
    idempotencyKey: '' // optional
);```

## documents-materials-purge

Delete for good the sales material that outlived the trash retention

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsPurge(
    data: [],
    idempotencyKey: '' // optional
);```

## documents-materials-delete

Move one item to the trash, or delete a trashed one for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## documents-materials-get

Read one item of sales material

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsGet(
    id: ''
);```

## documents-materials-update

Edit one item of sales material

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;
use Revenexx\Enums\MaterialSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsUpdate(
    id: '',
    byteSize: 2457600, // optional
    category: 'price_lists', // optional
    contentType: 'application/pdf', // optional
    description: 'Net prices for industrial customers, valid from January.', // optional
    externalId: 'NC-4711', // optional
    externalRefs: [
        'archive' => 'ARC-2026-99817',
        'business-central' => 'BC-INV-000412'
    ], // optional
    externalUrl: 'https://files.example.test/material/katalog-2027.pdf', // optional
    filename: 'Preisliste-Industrie-2027.pdf', // optional
    language: 'de', // optional
    metadata: [
        'erp_series' => 'RE'
    ], // optional
    pageCount: 24, // optional
    pinnedDefault: true, // optional
    productRefs: [
        'SKU-100245',
        'SKU-100246'
    ], // optional
    shareable: true, // optional
    source: MaterialSource::STORAGE(), // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'Belegart' => 'Rechnung'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-09-28T05:45:00.000Z', // optional
    storageAssetId: 'ast_3c91e07b5a', // optional
    tags: [
        'industry',
        'net-prices'
    ], // optional
    title: 'Preisliste Industrie 2027', // optional
    validFrom: '2027-01-01', // optional
    validUntil: '2027-12-31', // optional
    idempotencyKey: '' // optional
);```

## documents-materials-link

Get a link to one item's bytes

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsLink(
    id: '',
    idempotencyKey: '' // optional
);```

## documents-materials-replace

Replace the file of one item: a new version

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;
use Revenexx\Enums\MaterialSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsReplace(
    id: '',
    filename: 'Preisliste-Industrie-2027.pdf',
    byteSize: 2457600, // optional
    category: 'price_lists', // optional
    contentType: 'application/pdf', // optional
    description: 'Net prices for industrial customers, valid from January.', // optional
    externalId: 'NC-4711', // optional
    externalRefs: [
        'archive' => 'ARC-2026-99817',
        'business-central' => 'BC-INV-000412'
    ], // optional
    externalUrl: 'https://files.example.test/material/katalog-2027.pdf', // optional
    language: 'de', // optional
    metadata: [
        'erp_series' => 'RE'
    ], // optional
    pageCount: 24, // optional
    pinnedDefault: true, // optional
    productRefs: [
        'SKU-100245',
        'SKU-100246'
    ], // optional
    shareable: true, // optional
    source: MaterialSource::STORAGE(), // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'Belegart' => 'Rechnung'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-09-28T05:45:00.000Z', // optional
    storageAssetId: 'ast_3c91e07b5a', // optional
    tags: [
        'industry',
        'net-prices'
    ], // optional
    title: 'Preisliste Industrie 2027', // optional
    validFrom: '2027-01-01', // optional
    validUntil: '2027-12-31', // optional
    idempotencyKey: '' // optional
);```

## documents-materials-restore

Take one item of sales material back out of the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialsRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## documents-material-shares-create

Pass one item of sales material to a customer as a tracked link

```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialSharesCreate(
    id: '',
    organizationId: '',
    contactId: '', // optional
    idempotencyKey: '' // optional
);```
