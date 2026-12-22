# products

## products-list

List products

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductsTrashed;
use Revenexx\Enums\ProductsKind;
use Revenexx\Enums\ProductsListStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    trashed: ProductsTrashed::ONLY(), // optional
    id: '', // optional
    sku: 'ACME-4711-BLK', // optional
    kind: ProductsKind::SIMPLE(), // optional
    parentId: '', // optional
    familyId: '', // optional
    familyVariantId: '', // optional
    manufacturerId: '', // optional
    enabled: true, // optional
    status: ProductsListStatus::DRAFT(), // optional
    statusChangedAt: '2026-01-01T12:00:00Z', // optional
    channelRelease: '{}', // optional
    channels: '{webshop-de,punchout}', // optional
    taxClass: 'standard', // optional
    baseValues: '{}', // optional
    attributeValues: '{}', // optional
    label: 'Akku-Bohrschrauber 18V', // optional
    quantifiedAssociations: '{}', // optional
    completeness: '{}', // optional
    manufacturerGpsrComplete: true, // optional
    thumbnail: 'acme/products/S1230020C1TI25_front.jpg', // optional
    classificationPending: true, // optional
    highlightAttributes: '[]', // optional
    externalId: 'ART-4711', // optional
    externalRefs: '{}', // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    sourceData: '{}', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    deletedAt: '2026-01-01T12:00:00Z', // optional
    deletedBy: 'merchant@example.com', // optional
    deletedById: '283746592837465012', // optional
    trashBatch: '', // optional
    purgeAt: '2026-01-01T12:00:00Z', // optional
    purgeBlockedReason: '\'S1230020C1TI25\' still has stock at 2 location(s)' // optional
);```

## products-create

Create product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductsKind;
use Revenexx\Enums\ProductsStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsCreate(
    sku: 'ACME-4711-BLK',
    attributeValues: [
        'channel_locale_specific' => [
            'b2b' => [
                'de' => [
                    'description' => 'Staffelpreise auf Anfrage.'
                ]
            ]
        ],
        'channel_specific' => [
            'b2b' => [
                'minimum_order_quantity' => 6
            ]
        ],
        'common' => [
            'colour' => 'black',
            'manufacturer_aid' => '4711-BLK',
            'net_weight' => 2.4
        ],
        'locale_specific' => [
            'de' => [
                'description' => 'Bürstenloser Motor, 2 Akkus im Set.',
                'name' => 'Akku-Bohrschrauber 18V'
            ],
            'en' => [
                'name' => '18V cordless drill'
            ]
        ]
    ], // optional
    baseValues: [
        'country_of_origin' => 'DE',
        'customs_tariff_number' => '82055980',
        'gtin' => '4012345000009',
        'min_order_quantity' => 10,
        'order_interval' => 5,
        'unit' => 'piece'
    ], // optional
    categoryId: '', // optional
    channelRelease: [
        'marketplace' => 'in_review',
        'webshop-de' => 'released'
    ], // optional
    channels: [
        'webshop-de',
        'punchout'
    ], // optional
    copyFrom: '', // optional
    deletedAt: '2026-01-01T12:00:00Z', // optional
    deletedBy: 'merchant@example.com', // optional
    deletedById: '283746592837465012', // optional
    enabled: true, // optional
    externalId: 'ART-4711', // optional
    externalRefs: [
        'entitys' => '4711',
        'gtin' => '4012345000009'
    ], // optional
    familyId: '', // optional
    familyVariantId: '', // optional
    highlightAttributes: [
        'etim_ef000227',
        'etim_ef000008'
    ], // optional
    kind: ProductsKind::SIMPLE(), // optional
    manufacturerId: '', // optional
    name: 'Akku-Bohrschrauber 18V', // optional
    parentId: '', // optional
    purgeAt: '2026-01-01T12:00:00Z', // optional
    purgeBlockedReason: '\'S1230020C1TI25\' still has stock at 2 location(s)', // optional
    quantifiedAssociations: [
        'PRODUCT_SET' => [
            'product_models' => [],
            'products' => [
                [
                    'identifier' => 'ACME-4711-CASTER',
                    'quantity' => 4
                ]
            ]
        ]
    ], // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'BMECAT_GROUP' => 'EL-4711'
        ],
        'system' => 'pim'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    status: ProductsStatus::DRAFT(), // optional
    taxClass: 'standard', // optional
    trashBatch: '', // optional
    idempotencyKey: '' // optional
);```

## products-batch

Resolve many products at once

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsBatch(
    badges: true, // optional
    full: true, // optional
    ids: [], // optional
    skus: [], // optional
    idempotencyKey: '' // optional
);```

## products-classification-summary

How classified the assortment is

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsClassificationSummary(
    below: 1, // optional
    top: 1 // optional
);```

## products-classification-values-resolve

Resolve classification values for an import

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsClassificationValuesResolve(
    items: [],
    correlationId: 'job-7f3c:4', // optional
    createAttributes: true, // optional
    createOwnFeatures: true, // optional
    language: 'deu', // optional
    languages: [], // optional
    idempotencyKey: '' // optional
);```

## products-classification-values-settle

Settle classification values stored unverified

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsClassificationValuesSettle(
    cursor: '', // optional
    idempotencyKey: '' // optional
);```

## products-grid

Browse the product grid

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductsKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsGrid(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    q: 'cordless drill', // optional
    kind: ProductsKind::SIMPLE(), // optional
    enabled: true, // optional
    familyId: '' // optional
);```

## products-highlights-assign

Set the highlights of many products from feature labels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsHighlightsAssign(
    rows: [],
    clearEmpty: true, // optional
    dryRun: true, // optional
    prefer: [
        'farbe' => 'etim_ef000007'
    ], // optional
    idempotencyKey: '' // optional
);```

## products-labels

Resolve product display names

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsLabels(
    channel: 'shop', // optional
    ids: [], // optional
    skus: [], // optional
    idempotencyKey: '' // optional
);```

## products-product-associations-list

List product associations

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductAssociationsList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    productId: '', // optional
    associationTypeId: '', // optional
    targetProductId: '', // optional
    quantity: 9.99, // optional
    position: 1, // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z' // optional
);```

## products-product-associations-create

Create product association

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductAssociationsCreate(
    associationTypeId: '',
    productId: '',
    targetProductId: '',
    position: 1, // optional
    quantity: 4, // optional
    idempotencyKey: '' // optional
);```

## products-product-associations-delete

Delete product association

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductAssociationsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## products-product-associations-get

Get product association

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductAssociationsGet(
    id: ''
);```

## products-product-associations-update

Update product association

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductAssociationsUpdate(
    id: '',
    associationTypeId: '', // optional
    position: 1, // optional
    productId: '', // optional
    quantity: 4, // optional
    targetProductId: '', // optional
    idempotencyKey: '' // optional
);```

## products-product-classifications-list

List product classifications

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductsProductClassificationsListSource;
use Revenexx\Enums\ProductsProductClassificationsListCheckState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductClassificationsList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    productId: '', // optional
    system: 'ETIM', // optional
    release: '10.0', // optional
    classCode: 'EC000062', // optional
    source: ProductsProductClassificationsListSource::IMPORT(), // optional
    checkState: ProductsProductClassificationsListCheckState::VERIFIED(), // optional
    completeness: '{}', // optional
    position: 1, // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z' // optional
);```

## products-product-classifications-create

Create product classification

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductClassificationsSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductClassificationsCreate(
    classCode: 'EC000062',
    productId: '',
    system: 'ETIM',
    position: 1, // optional
    release: '10.0', // optional
    source: ProductClassificationsSource::IMPORT(), // optional
    idempotencyKey: '' // optional
);```

## products-product-classifications-delete

Delete product classification

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductClassificationsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## products-product-classifications-get

Get product classification

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductClassificationsGet(
    id: ''
);```

## products-product-classifications-update

Update product classification

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductClassificationsSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsProductClassificationsUpdate(
    id: '',
    classCode: 'EC000062', // optional
    position: 1, // optional
    productId: '', // optional
    release: '10.0', // optional
    source: ProductClassificationsSource::IMPORT(), // optional
    system: 'ETIM', // optional
    idempotencyKey: '' // optional
);```

## products-release-migration

Release the enabled drafts from before the release status, once

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsReleaseMigration(
    cursor: '', // optional
    dryRun: true, // optional
    idempotencyKey: '' // optional
);```

## products-setup

Read the setup checklist

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsSetup();
```

## products-setup-unmark

Remove the hand mark from a setup step

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsSetupUnmark(
    key: 'release',
    idempotencyKey: '' // optional
);```

## products-setup-mark

Mark a setup step done by hand

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsSetupMark(
    key: 'release',
    idempotencyKey: '' // optional
);```

## products-tax-classes-usage

Count the products using a tax class

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsTaxClassesUsage(
    code: 'reduced'
);```

## products-text-mappings-list

List text mappings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductsTextMappingsListApplyState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsTextMappingsList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    system: 'ETIM', // optional
    feature: 'EF000007', // optional
    attributeCode: 'etim_ef000007', // optional
    locale: 'de', // optional
    text: 'Anthrazit', // optional
    textKey: 'anthrazit', // optional
    valueCode: 'EV000154', // optional
    featureLabel: '{}', // optional
    valueLabel: '{}', // optional
    applyState: ProductsTextMappingsListApplyState::PENDING(), // optional
    applyCursor: '', // optional
    appliedProducts: 1, // optional
    appliedAt: '2026-01-01T12:00:00Z', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z' // optional
);```

## products-text-mappings-create

Create text mapping

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsTextMappingsCreate(
    feature: 'EF000007',
    system: 'ETIM',
    text: 'Anthrazit',
    valueCode: 'EV000154',
    locale: 'de', // optional
    idempotencyKey: '' // optional
);```

## products-text-mappings-delete

Delete text mapping

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsTextMappingsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## products-text-mappings-get

Get text mapping

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsTextMappingsGet(
    id: ''
);```

## products-text-mappings-update

Update text mapping

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsTextMappingsUpdate(
    id: '',
    feature: 'EF000007', // optional
    locale: 'de', // optional
    system: 'ETIM', // optional
    text: 'Anthrazit', // optional
    valueCode: 'EV000154', // optional
    idempotencyKey: '' // optional
);```

## products-text-mappings-apply

Go on applying a text mapping

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsTextMappingsApply(
    id: '',
    restart: false, // optional
    idempotencyKey: '' // optional
);```

## products-thumbnails-refresh

Store the thumbnail of every product again

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsThumbnailsRefresh(
    cursor: '', // optional
    dryRun: true, // optional
    idempotencyKey: '' // optional
);```

## products-empty-trash

Empty the trash of products

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsEmptyTrash(
    idempotencyKey: '' // optional
);```

## products-vocabularies-list

List vocabularies

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsVocabulariesList();
```

## products-vocabularies-get

Get vocabulary

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsVocabulariesGet(
    name: 'product-kinds'
);```

## products-delete

Move product to the trash, or delete it for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## products-get

Get product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsGet(
    id: ''
);```

## products-update

Update product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductsKind;
use Revenexx\Enums\ProductsStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsUpdate(
    id: '',
    attributeValues: [
        'channel_locale_specific' => [
            'b2b' => [
                'de' => [
                    'description' => 'Staffelpreise auf Anfrage.'
                ]
            ]
        ],
        'channel_specific' => [
            'b2b' => [
                'minimum_order_quantity' => 6
            ]
        ],
        'common' => [
            'colour' => 'black',
            'manufacturer_aid' => '4711-BLK',
            'net_weight' => 2.4
        ],
        'locale_specific' => [
            'de' => [
                'description' => 'Bürstenloser Motor, 2 Akkus im Set.',
                'name' => 'Akku-Bohrschrauber 18V'
            ],
            'en' => [
                'name' => '18V cordless drill'
            ]
        ]
    ], // optional
    baseValues: [
        'country_of_origin' => 'DE',
        'customs_tariff_number' => '82055980',
        'gtin' => '4012345000009',
        'min_order_quantity' => 10,
        'order_interval' => 5,
        'unit' => 'piece'
    ], // optional
    channelRelease: [
        'marketplace' => 'in_review',
        'webshop-de' => 'released'
    ], // optional
    channels: [
        'webshop-de',
        'punchout'
    ], // optional
    deletedAt: '2026-01-01T12:00:00Z', // optional
    deletedBy: 'merchant@example.com', // optional
    deletedById: '283746592837465012', // optional
    enabled: true, // optional
    externalId: 'ART-4711', // optional
    externalRefs: [
        'entitys' => '4711',
        'gtin' => '4012345000009'
    ], // optional
    familyId: '', // optional
    familyVariantId: '', // optional
    highlightAttributes: [
        'etim_ef000227',
        'etim_ef000008'
    ], // optional
    kind: ProductsKind::SIMPLE(), // optional
    manufacturerId: '', // optional
    parentId: '', // optional
    purgeAt: '2026-01-01T12:00:00Z', // optional
    purgeBlockedReason: '\'S1230020C1TI25\' still has stock at 2 location(s)', // optional
    quantifiedAssociations: [
        'PRODUCT_SET' => [
            'product_models' => [],
            'products' => [
                [
                    'identifier' => 'ACME-4711-CASTER',
                    'quantity' => 4
                ]
            ]
        ]
    ], // optional
    sku: 'ACME-4711-BLK', // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'BMECAT_GROUP' => 'EL-4711'
        ],
        'system' => 'pim'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    status: ProductsStatus::DRAFT(), // optional
    taxClass: 'standard', // optional
    trashBatch: '', // optional
    idempotencyKey: '' // optional
);```

## products-attribute-set

Set one attribute value on a product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsAttributeSet(
    id: '',
    attribute: 'material',
    value: 'Edelstahl',
    locale: 'de', // optional
    idempotencyKey: '' // optional
);```

## products-channels-assign

Assign sales channels to a product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductChannelsAssignRequestMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsChannelsAssign(
    id: '',
    channels: [
        'webshop-de',
        'punchout'
    ],
    mode: ProductChannelsAssignRequestMode::ADD(), // optional
    idempotencyKey: '' // optional
);```

## products-classification-change

Change a product's class

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsClassificationChange(
    id: '',
    classCode: 'EC000062',
    system: 'ETIM',
    release: '10.0', // optional
    idempotencyKey: '' // optional
);```

## products-classification-form

A product's class as a form

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsClassificationForm(
    id: '',
    system: 'ETIM'
);```

## products-classification-suggestions

Suggest classes for a product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsClassificationSuggestions(
    id: '',
    system: 'ETIM',
    limit: 1, // optional
    lang: 'de,en' // optional
);```

## products-classification-values-write

Save feature values of a product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsClassificationValuesWrite(
    id: '',
    system: 'ETIM',
    classCode: 'EC000062', // optional
    feature: 'EF000007', // optional
    value: '35 mm', // optional
    valueCode: 'EV000080', // optional
    values: [
        'EF000007' => 'rot',
        'EF000008' => '35 mm'
    ], // optional
    idempotencyKey: '' // optional
);```

## products-completeness

Compute product completeness

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsCompleteness(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## products-copy

Copy a product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;
use Revenexx\Enums\ProductCopyRequestParts;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsCopy(
    id: '',
    sku: 'ACME-4712-BLK',
    parts: [ProductCopyRequestParts::ATTRIBUTES(), ProductCopyRequestParts::IMAGES()], // optional
    idempotencyKey: '' // optional
);```

## products-family-assign

Assign a family to a product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsFamilyAssign(
    id: '',
    familyCode: '', // optional
    familyId: '', // optional
    idempotencyKey: '' // optional
);```

## products-highlight-options

What a product's own highlights can be picked from

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsHighlightOptions(
    id: ''
);```

## products-image-alt-set

Set one product image's alt text in one language

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsImageAltSet(
    id: '',
    alt: 'Karteikarten A6, Vorderseite',
    image: 'S1_front',
    locale: 'de',
    idempotencyKey: '' // optional
);```

## products-manufacturer-assign

Link a product to a manufacturer

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsManufacturerAssign(
    id: '',
    manufacturerId: '',
    idempotencyKey: '' // optional
);```

## products-restore

Restore product from the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Products;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$products = new Products($client);

$result = $products->productsRestore(
    id: '',
    idempotencyKey: '' // optional
);```
