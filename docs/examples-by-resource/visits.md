# visits

## visits-list

List visits in reach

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

## visits-start

Start a visit, planned or unplanned

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Visits;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visits = new Visits($client);

$result = $visits->visitsStart(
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

## visits-get

Read one visit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Visits;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visits = new Visits($client);

$result = $visits->visitsGet(
    id: ''
);```

## visits-cancel

Cancel a visit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Visits;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visits = new Visits($client);

$result = $visits->visitsCancel(
    id: '',
    reason: '', // optional
    idempotencyKey: '' // optional
);```

## visits-check-ins-list

Read the check-ins of a visit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Visits;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visits = new Visits($client);

$result = $visits->visitsCheckInsList(
    id: ''
);```

## visits-check-in

Check in or out of a visit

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

## visits-complete

Complete a visit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Visits;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visits = new Visits($client);

$result = $visits->visitsComplete(
    id: '',
    endedAt: '2026-01-01T12:00:00Z', // optional
    outcome: '', // optional
    idempotencyKey: '' // optional
);```
