```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsSystems;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsSystems = new ClassificationsSystems($client);

$result = $classificationsSystems->classificationsSystemsResolve(
    system: 'ETIM',
    classes: [], // optional
    features: [], // optional
    languages: [], // optional
    release: '', // optional
    units: [], // optional
    values: [], // optional
    idempotencyKey: '' // optional
);```
