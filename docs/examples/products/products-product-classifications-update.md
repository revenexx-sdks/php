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
