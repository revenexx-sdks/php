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
