```php
<?php

use Revenexx\Client;
use Revenexx\Services\JourneysWatches;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeysWatches = new JourneysWatches($client);

$result = $journeysWatches->journeysWatchesCreate(
    contactId: '', // optional
    email: '', // optional
    market: '', // optional
    productId: '', // optional
    sku: '', // optional
    source: '', // optional
    idempotencyKey: '' // optional
);```
