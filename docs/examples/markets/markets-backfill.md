```php
<?php

use Revenexx\Client;
use Revenexx\Services\Markets;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$markets = new Markets($client);

$result = $markets->marketsBackfill(
    id: 'northwind',
    source: 'northwind',
    currencies: true, // optional
    locales: true, // optional
    taxClasses: true, // optional
    idempotencyKey: '' // optional
);```
