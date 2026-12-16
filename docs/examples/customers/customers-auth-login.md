```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthLogin(
    password: '',
    email: 'einkauf@example.com', // optional
    identifier: 'einkauf@example.com', // optional
    idempotencyKey: '' // optional
);```
