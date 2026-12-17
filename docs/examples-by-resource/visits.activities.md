# visits.activities

## visits-activities-list

List activities in reach

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsActivities;
use Revenexx\Enums\VisitsActivitiesListOrder;
use Revenexx\Enums\VisitsActivitiesListKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsActivities = new VisitsActivities($client);

$result = $visitsActivities->visitsActivitiesList(
    limit: 1, // optional
    offset: 1, // optional
    order: VisitsActivitiesListOrder::OCCURREDATASC(), // optional
    organizationId: '', // optional
    contactId: '', // optional
    owner: '', // optional
    kind: VisitsActivitiesListKind::NOTE(), // optional
    from: '2026-01-01T12:00:00Z', // optional
    to: '2026-01-01T12:00:00Z' // optional
);```

## visits-activities-create

Log a note or a call for a customer

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsActivities;
use Revenexx\Enums\VisitsActivitiesListKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsActivities = new VisitsActivities($client);

$result = $visitsActivities->visitsActivitiesCreate(
    kind: VisitsActivitiesListKind::NOTE(),
    organizationId: '',
    text: '',
    clientId: '', // optional
    contactId: '', // optional
    contactName: '', // optional
    followUp: [], // optional
    occurredAt: '2026-01-01T12:00:00Z', // optional
    owner: '', // optional
    idempotencyKey: '' // optional
);```

## visits-activities-get

Read one activity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsActivities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsActivities = new VisitsActivities($client);

$result = $visitsActivities->visitsActivitiesGet(
    id: ''
);```
