```php
<?php

use Revenexx\Client;
use Revenexx\Services\CartsItems;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$cartsItems = new CartsItems($client);

$result = $cartsItems->cartsItemsReplace(
    cartId: '',
    items: [],
    sessionKey: 'a1b2c3d4e5f6', // optional
    idempotencyKey: '' // optional
);```
