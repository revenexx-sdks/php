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
