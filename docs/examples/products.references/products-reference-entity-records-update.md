```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsReferences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsReferences = new ProductsReferences($client);

$result = $productsReferences->productsReferenceEntityRecordsUpdate(
    id: '',
    active: true, // optional
    attributeValues: [
        'common' => [
            'country' => 'DE',
            'founded' => 1946
        ],
        'locale_specific' => [
            'de' => [
                'description' => 'Werkzeughersteller aus Süddeutschland.'
            ]
        ]
    ], // optional
    code: 'acme_tools', // optional
    externalId: 'MFR-0815', // optional
    externalRefs: [
        'entitys' => '4711',
        'gtin' => '4012345000009'
    ], // optional
    labels: [
        'de' => 'Acme Tools',
        'en' => 'Acme Tools'
    ], // optional
    referenceEntityId: '', // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'BMECAT_GROUP' => 'EL-4711'
        ],
        'system' => 'pim'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```
