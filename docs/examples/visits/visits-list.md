```php
<?php

use Revenexx\Client;
use Revenexx\Services\Visits;
use Revenexx\Enums\VisitsListOrder;
use Revenexx\Enums\VisitsListState;
use Revenexx\Enums\VisitsListReportState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visits = new Visits($client);

$result = $visits->visitsList(
    limit: 1, // optional
    offset: 1, // optional
    order: VisitsListOrder::VISITDATEASC(), // optional
    owner: '', // optional
    organizationId: '', // optional
    state: VisitsListState::OPEN(), // optional
    purpose: '', // optional
    outcome: '', // optional
    appointmentId: '', // optional
    reportState: VisitsListReportState::NONE(), // optional
    visitDate: '2026-01-01' // optional
);```
