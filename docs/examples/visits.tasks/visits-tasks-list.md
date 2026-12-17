```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTasks;
use Revenexx\Enums\VisitsTasksListOrder;
use Revenexx\Enums\VisitsTasksListState;
use Revenexx\Enums\VisitsTasksListSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTasks = new VisitsTasks($client);

$result = $visitsTasks->visitsTasksList(
    limit: 1, // optional
    offset: 1, // optional
    order: VisitsTasksListOrder::DUEATASC(), // optional
    assignee: '', // optional
    state: VisitsTasksListState::OPEN(), // optional
    organizationId: '', // optional
    contactId: '', // optional
    linkKind: '', // optional
    linkId: '', // optional
    source: VisitsTasksListSource::MANUAL(), // optional
    reassign: true, // optional
    contactEventId: '', // optional
    dueBefore: '2026-01-01T12:00:00Z' // optional
);```
