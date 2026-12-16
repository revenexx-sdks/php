```php
<?php

use Revenexx\Client;
use Revenexx\Services\Carts;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$carts = new Carts($client);

$result = $carts->cartsOrder(
    id: '',
    sessionKey: 'a1b2c3d4e5f6', // optional
    orderRef: 'SO-10042', // optional
    idempotencyKey: '' // optional
);```
