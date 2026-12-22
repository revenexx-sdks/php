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
