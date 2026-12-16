```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthMfaChallengeConfirm(
    challengeId: 'chl_19e0c4b7aa',
    code: '',
    sessionSecret: '',
    idempotencyKey: '' // optional
);```
