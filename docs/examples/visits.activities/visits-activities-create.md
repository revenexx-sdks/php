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
