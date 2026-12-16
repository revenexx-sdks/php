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

$result = $paymentsLedger->paymentsConfirm(
    id: '',
    returnParams: [
        'checksum' => '…',
        'rx_payment' => '…',
        'status' => 'SUCCESS',
        'tid' => '14500000000000001',
        'txn_secret' => '…'
    ], // optional
    idempotencyKey: '' // optional
);```
