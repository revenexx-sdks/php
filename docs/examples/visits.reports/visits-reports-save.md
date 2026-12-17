```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsReports;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsReports = new VisitsReports($client);

$result = $visitsReports->visitsReportsSave(
    id: '',
    answers: [], // optional
    clientId: '', // optional
    photos: [], // optional
    summary: '', // optional
    templateId: '', // optional
    idempotencyKey: '' // optional
);```
