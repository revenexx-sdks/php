```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsVisits;
use Revenexx\Enums\VisitsVisitsListOrder;
use Revenexx\Enums\VisitsVisitsListState;
use Revenexx\Enums\ReportState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsVisits = new VisitsVisits($client);

$result = $visitsVisits->visitsVisitsList(
    limit: 1, // optional
    offset: 1, // optional
    order: VisitsVisitsListOrder::VISITDATEASC(), // optional
    owner: '', // optional
    organizationId: '', // optional
    state: VisitsVisitsListState::OPEN(), // optional
    purpose: '', // optional
    outcome: '', // optional
    appointmentId: '', // optional
    reportState: ReportState::NONE(), // optional
    visitDate: '2026-01-01' // optional
);```
