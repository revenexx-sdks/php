```php
<?php

use Revenexx\Client;
use Revenexx\Services\Visits;
use Revenexx\Enums\VisitsCheckInKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visits = new Visits($client);

$result = $visits->visitsCheckIn(
    id: '',
    kind: VisitsCheckInKind::ARRIVAL(),
    accuracyM: 9.99, // optional
    at: '2026-01-01T12:00:00Z', // optional
    clientId: '', // optional
    latitude: 9.99, // optional
    longitude: 9.99, // optional
    idempotencyKey: '' // optional
);```
