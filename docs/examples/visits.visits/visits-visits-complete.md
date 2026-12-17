```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsVisits;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsVisits = new VisitsVisits($client);

$result = $visitsVisits->visitsVisitsComplete(
    id: '',
    endedAt: '2026-01-01T12:00:00Z', // optional
    outcome: '', // optional
    idempotencyKey: '' // optional
);```
