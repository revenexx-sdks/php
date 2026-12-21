```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyCustomersContactsAct(
    organizationId: '',
    contactId: '',
    reason: 'placed a telephone order', // optional
    idempotencyKey: '', // optional
    tour: 'quick-order', // optional
    tourCounts: false // optional
);```
