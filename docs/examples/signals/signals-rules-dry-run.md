```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsRulesDryRun(
    rule: '',
    days: 1, // optional
    factor: 9.99, // optional
    minOrders: 1, // optional
    minValue: 9.99, // optional
    percent: 9.99, // optional
    idempotencyKey: '' // optional
);```
