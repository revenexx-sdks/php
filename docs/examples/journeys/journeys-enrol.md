```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysEnrol(
    id: '',
    contactId: '', // optional
    data: [], // optional
    email: '', // optional
    key: '', // optional
    market: '', // optional
    idempotencyKey: '' // optional
);```
