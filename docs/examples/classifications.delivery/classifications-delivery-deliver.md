```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsDelivery;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsDelivery = new ClassificationsDelivery($client);

$result = $classificationsDelivery->classificationsDeliveryDeliver(
    productIds: [],
    features: true, // optional
    locale: 'de-DE', // optional
    target: [], // optional
    idempotencyKey: '' // optional
);```
