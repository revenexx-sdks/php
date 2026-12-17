```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsStandards;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsStandards = new ClassificationsStandards($client);

$result = $classificationsStandards->classificationsStandardsList(
    inUse: true, // optional
    requestable: true, // optional
    readable: true // optional
);```
