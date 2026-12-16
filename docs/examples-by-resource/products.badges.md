# products.badges

## products-badge-assignments-list

List label assignments

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgeAssignmentsList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    productId: '', // optional
    badgeId: '', // optional
    source: 'promotions', // optional
    sourceRef: 'PROMO-2026-XMAS', // optional
    validFrom: '2026-01-01T12:00:00Z', // optional
    validUntil: '2026-01-01T12:00:00Z', // optional
    whileInStock: true, // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z' // optional
);```

## products-badge-assignments-create

Create label assignment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgeAssignmentsCreate(
    badgeId: '',
    productId: '',
    source: 'promotions', // optional
    sourceRef: 'PROMO-2026-XMAS', // optional
    validFrom: '2026-01-01T12:00:00Z', // optional
    validUntil: '2026-01-01T12:00:00Z', // optional
    whileInStock: false, // optional
    idempotencyKey: '' // optional
);```

## products-badge-assignments-delete

Delete label assignment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgeAssignmentsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## products-badge-assignments-get

Get label assignment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgeAssignmentsGet(
    id: ''
);```

## products-badge-assignments-update

Update label assignment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgeAssignmentsUpdate(
    id: '',
    badgeId: '', // optional
    productId: '', // optional
    source: 'promotions', // optional
    sourceRef: 'PROMO-2026-XMAS', // optional
    validFrom: '2026-01-01T12:00:00Z', // optional
    validUntil: '2026-01-01T12:00:00Z', // optional
    whileInStock: false, // optional
    idempotencyKey: '' // optional
);```

## products-badges-list

List labels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;
use Revenexx\Enums\ProductsBadgesListTone;
use Revenexx\Enums\RuleMatch;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    code: 'sale', // optional
    labels: '{}', // optional
    tone: ProductsBadgesListTone::SALE(), // optional
    icon: 'tag-price-linear', // optional
    priority: 1, // optional
    rules: '{}', // optional
    ruleMatch: RuleMatch::ALL(), // optional
    active: true, // optional
    externalId: 'SALE', // optional
    externalRefs: '{}', // optional
    metadata: '{}', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z' // optional
);```

## products-badges-create

Create label

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;
use Revenexx\Enums\BadgesRuleMatch;
use Revenexx\Enums\BadgesTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesCreate(
    code: 'sale',
    active: true, // optional
    externalId: 'SALE', // optional
    externalRefs: [
        'entitys' => '4711',
        'gtin' => '4012345000009'
    ], // optional
    icon: 'tag-price-linear', // optional
    labels: [
        'de' => 'Aktion',
        'en' => 'Promotion'
    ], // optional
    metadata: [
        'do_not_export' => true,
        'sync_owner' => 'erp-nightly'
    ], // optional
    priority: 10, // optional
    ruleMatch: BadgesRuleMatch::ALL(), // optional
    rules: [
        'conditions' => [
            [
                'field' => 'attribute:sale_flag',
                'operator' => 'eq',
                'value' => true
            ],
            [
                'field' => 'in_stock',
                'operator' => 'eq',
                'value' => true
            ]
        ]
    ], // optional
    tone: BadgesTone::SALE(), // optional
    idempotencyKey: '' // optional
);```

## products-badges-recompute

Work out every label again

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesRecompute(
    cursor: '', // optional
    idempotencyKey: '' // optional
);```

## products-badges-resolve

Read the labels of many products

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesResolve(
    locale: 'de', // optional
    productIds: [], // optional
    skus: [], // optional
    idempotencyKey: '' // optional
);```

## products-badges-delete

Delete label

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## products-badges-get

Get label

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesGet(
    id: ''
);```

## products-badges-update

Update label

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;
use Revenexx\Enums\BadgesRuleMatch;
use Revenexx\Enums\BadgesTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesUpdate(
    id: '',
    active: true, // optional
    code: 'sale', // optional
    externalId: 'SALE', // optional
    externalRefs: [
        'entitys' => '4711',
        'gtin' => '4012345000009'
    ], // optional
    icon: 'tag-price-linear', // optional
    labels: [
        'de' => 'Aktion',
        'en' => 'Promotion'
    ], // optional
    metadata: [
        'do_not_export' => true,
        'sync_owner' => 'erp-nightly'
    ], // optional
    priority: 10, // optional
    ruleMatch: BadgesRuleMatch::ALL(), // optional
    rules: [
        'conditions' => [
            [
                'field' => 'attribute:sale_flag',
                'operator' => 'eq',
                'value' => true
            ],
            [
                'field' => 'in_stock',
                'operator' => 'eq',
                'value' => true
            ]
        ]
    ], // optional
    tone: BadgesTone::SALE(), // optional
    idempotencyKey: '' // optional
);```

## products-badges-assign

Put a label on products

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesAssign(
    id: '',
    productIds: [], // optional
    replace: true, // optional
    skus: [], // optional
    source: 'promotions', // optional
    sourceRef: 'PROMO-2026-XMAS', // optional
    validFrom: '2026-01-01T12:00:00Z', // optional
    validUntil: '2026-01-01T12:00:00Z', // optional
    whileInStock: true, // optional
    idempotencyKey: '' // optional
);```

## products-badges-rules-preview

Preview a label rule

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;
use Revenexx\Enums\BadgeRuleMatch;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesRulesPreview(
    id: '',
    conditions: [],
    ruleMatch: BadgeRuleMatch::ALL(), // optional
    idempotencyKey: '' // optional
);```

## products-badges-unassign

Take a label back from products

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesUnassign(
    id: '',
    productIds: [], // optional
    skus: [], // optional
    source: 'promotions', // optional
    sourceRef: 'PROMO-2026-XMAS', // optional
    idempotencyKey: '' // optional
);```

## products-product-badges-list

List product labels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;
use Revenexx\Enums\ProductsProductBadgesListSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsProductBadgesList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    productId: '', // optional
    badgeId: '', // optional
    position: 1, // optional
    source: ProductsProductBadgesListSource::RULE(), // optional
    validUntil: '2026-01-01T12:00:00Z', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z' // optional
);```

## products-product-badges-get

Get product label

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsProductBadgesGet(
    id: ''
);```
