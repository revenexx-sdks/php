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
