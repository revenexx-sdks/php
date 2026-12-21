```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesRecompute(
    id: '',
    restart: true, // optional
    idempotencyKey: '' // optional
);```
