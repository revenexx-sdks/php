```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsCustomEffectTypesCreate(
    name: '',
    active: true, // optional
    carriesAmount: true, // optional
    description: null, // optional
    metadata: null, // optional
    payloadShape: null, // optional
    title: null, // optional
    idempotencyKey: '' // optional
);```
