# visits.reports

## visits-reports-list

List visit reports in reach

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

## visits-reports-get

Read the report of a visit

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

$result = $visitsReports->visitsReportsGet(
    id: '',
    version: 1 // optional
);```

## visits-reports-save

Save the report draft of a visit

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

## visits-reports-amend

Start a correction of a submitted report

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

$result = $visitsReports->visitsReportsAmend(
    id: '',
    idempotencyKey: '' // optional
);```

## visits-reports-submit

Submit the report of a visit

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

$result = $visitsReports->visitsReportsSubmit(
    id: '',
    idempotencyKey: '' // optional
);```
