```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsTeamsUpdate(
    id: '',
    code: 'NORD', // optional
    description: 'Field and inside sales for the northern postcodes.', // optional
    name: 'Sales North', // optional
    idempotencyKey: '' // optional
);```
