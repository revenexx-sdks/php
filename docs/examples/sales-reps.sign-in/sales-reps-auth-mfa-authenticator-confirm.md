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

$result = $salesRepsSignIn->salesRepsAuthMfaAuthenticatorConfirm(
    code: '492 018',
    sessionSecret: '', // optional
    idempotencyKey: '' // optional
);```
