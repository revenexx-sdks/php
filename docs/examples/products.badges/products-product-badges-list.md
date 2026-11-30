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
