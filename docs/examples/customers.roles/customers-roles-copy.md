```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersRoles;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersRoles = new CustomersRoles($client);

$result = $customersRoles->customersRolesCopy(
    key: 'buyer',
    title: 'Einkäufer Werk 2',
    description: '', // optional
    keyBody: '', // optional
    idempotencyKey: '' // optional
);```
