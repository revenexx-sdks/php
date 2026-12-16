```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;
use Revenexx\Enums\RepSignInDecision;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthApprovalsAnswer(
    id: '',
    decision: RepSignInDecision::APPROVE(),
    code: '492018', // optional
    number: 47, // optional
    idempotencyKey: '' // optional
);```
