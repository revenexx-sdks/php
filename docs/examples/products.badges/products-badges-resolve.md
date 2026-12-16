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
