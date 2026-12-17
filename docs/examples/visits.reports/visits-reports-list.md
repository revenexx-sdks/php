```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsReports;
use Revenexx\Enums\VisitsReportsListOrder;
use Revenexx\Enums\VisitsReportsListState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsReports = new VisitsReports($client);

$result = $visitsReports->visitsReportsList(
    limit: 1, // optional
    offset: 1, // optional
    order: VisitsReportsListOrder::CREATEDATASC(), // optional
    visitId: '', // optional
    state: VisitsReportsListState::DRAFT(), // optional
    owner: '', // optional
    organizationId: '', // optional
    templateCode: '', // optional
    overdue: true // optional
);```
