```php
<?php

use Revenexx\Client;
use Revenexx\Services\Visits;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visits = new Visits($client);

$result = $visits->visitsCancel(
    id: '',
    reason: '', // optional
    idempotencyKey: '' // optional
);```
