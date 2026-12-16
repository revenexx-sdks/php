```php
<?php

use Revenexx\Client;
use Revenexx\Services\PaymentsLedger;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$paymentsLedger = new PaymentsLedger($client);

$result = $paymentsLedger->paymentsCancel(
    id: '',
    reason: 'Buyer cancelled by phone', // optional
    idempotencyKey: '' // optional
);```
