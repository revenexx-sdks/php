# visits.visits

## visits-visits-list

List visits in reach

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

## visits-visits-start

Start a visit, planned or unplanned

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

$result = $visitsVisits->visitsVisitsStart(
    contacts: [],
    purpose: '',
    appointmentId: '', // optional
    clientId: '', // optional
    organizationId: '', // optional
    owner: '', // optional
    placeLatitude: 9.99, // optional
    placeLongitude: 9.99, // optional
    startedAt: '2026-01-01T12:00:00Z', // optional
    visitDate: '2026-01-01', // optional
    idempotencyKey: '' // optional
);```

## visits-visits-get

Read one visit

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

$result = $visitsVisits->visitsVisitsGet(
    id: ''
);```

## visits-visits-cancel

Cancel a visit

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

$result = $visitsVisits->visitsVisitsCancel(
    id: '',
    reason: '', // optional
    idempotencyKey: '' // optional
);```

## visits-check-ins-list

Read the check-ins of a visit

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

$result = $visitsVisits->visitsCheckInsList(
    id: ''
);```

## visits-visits-check-in

Check in or out of a visit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsVisits;
use Revenexx\Enums\VisitsVisitsCheckInKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsVisits = new VisitsVisits($client);

$result = $visitsVisits->visitsVisitsCheckIn(
    id: '',
    kind: VisitsVisitsCheckInKind::ARRIVAL(),
    accuracyM: 9.99, // optional
    at: '2026-01-01T12:00:00Z', // optional
    clientId: '', // optional
    latitude: 9.99, // optional
    longitude: 9.99, // optional
    idempotencyKey: '' // optional
);```

## visits-visits-complete

Complete a visit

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
