```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;
use Revenexx\Enums\RepMfaFactor;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthMfaChallengeRequest(
    sessionSecret: '',
    factor: RepMfaFactor::EMAIL(), // optional
    idempotencyKey: '' // optional
);```
