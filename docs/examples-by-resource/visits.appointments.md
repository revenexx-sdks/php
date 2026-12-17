# visits.appointments

## visits-appointments-list

List appointments in reach

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsAppointments;
use Revenexx\Enums\VisitsAppointmentsListOrder;
use Revenexx\Enums\VisitsAppointmentsListState;
use Revenexx\Enums\VisitsAppointmentsListKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsAppointments = new VisitsAppointments($client);

$result = $visitsAppointments->visitsAppointmentsList(
    limit: 1, // optional
    offset: 1, // optional
    order: VisitsAppointmentsListOrder::STARTSATASC(), // optional
    owner: '', // optional
    organizationId: '', // optional
    state: VisitsAppointmentsListState::PLANNED(), // optional
    kind: VisitsAppointmentsListKind::VISIT(), // optional
    reassign: true, // optional
    visitId: '', // optional
    calendarState: '', // optional
    from: '2026-01-01T12:00:00Z', // optional
    to: '2026-01-01T12:00:00Z' // optional
);```

## visits-appointments-create

Plan an appointment with a customer

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsAppointments;
use Revenexx\Enums\VisitsAppointmentsListKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsAppointments = new VisitsAppointments($client);

$result = $visitsAppointments->visitsAppointmentsCreate(
    organizationId: '',
    startsAt: '2026-01-01T12:00:00Z',
    city: '', // optional
    clientId: '', // optional
    contactId: '', // optional
    contactName: '', // optional
    endsAt: '2026-01-01T12:00:00Z', // optional
    kind: VisitsAppointmentsListKind::VISIT(), // optional
    note: '', // optional
    owner: '', // optional
    placeLatitude: 9.99, // optional
    placeLongitude: 9.99, // optional
    street: '', // optional
    title: '', // optional
    idempotencyKey: '' // optional
);```

## visits-appointments-get

Read one appointment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsAppointments;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsAppointments = new VisitsAppointments($client);

$result = $visitsAppointments->visitsAppointmentsGet(
    id: ''
);```

## visits-appointments-update

Change, confirm or mark an appointment missed

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsAppointments;
use Revenexx\Enums\VisitsAppointmentsListKind;
use Revenexx\Enums\VisitsAppointmentsUpdateState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsAppointments = new VisitsAppointments($client);

$result = $visitsAppointments->visitsAppointmentsUpdate(
    id: '',
    city: '', // optional
    clientId: '', // optional
    contactId: '', // optional
    contactName: '', // optional
    endsAt: '2026-01-01T12:00:00Z', // optional
    kind: VisitsAppointmentsListKind::VISIT(), // optional
    note: '', // optional
    organizationId: '', // optional
    owner: '', // optional
    placeLatitude: 9.99, // optional
    placeLongitude: 9.99, // optional
    startsAt: '2026-01-01T12:00:00Z', // optional
    state: VisitsAppointmentsUpdateState::PLANNED(), // optional
    street: '', // optional
    title: '', // optional
    version: 1, // optional
    idempotencyKey: '' // optional
);```

## visits-appointments-cancel

Cancel an appointment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsAppointments;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsAppointments = new VisitsAppointments($client);

$result = $visitsAppointments->visitsAppointmentsCancel(
    id: '',
    reason: '', // optional
    idempotencyKey: '' // optional
);```

## visits-planner-range

The planner range for the Cockpit week grid

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsAppointments;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsAppointments = new VisitsAppointments($client);

$result = $visitsAppointments->visitsPlannerRange(
    from: '2026-01-01', // optional
    to: '2026-01-01', // optional
    owner: '' // optional
);```
