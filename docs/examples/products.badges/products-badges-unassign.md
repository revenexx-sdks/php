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
