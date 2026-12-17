```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialSharesOpen(
    token: 'q3Xv2Lr9TzB7cWm1Ka0pYe5uJ8fHd4Ns6Gi1Ro2Ex0A',
    idempotencyKey: '' // optional
);```
