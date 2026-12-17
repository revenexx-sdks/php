# visits.tasks

## visits-tasks-list

List tasks in reach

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

## visits-tasks-create

Create a task

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTasks;
use Revenexx\Enums\VisitsTasksCreateLinkKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTasks = new VisitsTasks($client);

$result = $visitsTasks->visitsTasksCreate(
    title: '',
    assignee: '', // optional
    clientId: '', // optional
    contactId: '', // optional
    contactName: '', // optional
    dueAt: '2026-01-01T12:00:00Z', // optional
    linkId: '', // optional
    linkKind: VisitsTasksCreateLinkKind::VISIT(), // optional
    note: '', // optional
    organizationId: '', // optional
    remindAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## visits-tasks-get

Read one task

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTasks;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTasks = new VisitsTasks($client);

$result = $visitsTasks->visitsTasksGet(
    id: ''
);```

## visits-tasks-update

Change a task

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTasks;
use Revenexx\Enums\VisitsTasksCreateLinkKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTasks = new VisitsTasks($client);

$result = $visitsTasks->visitsTasksUpdate(
    id: '',
    assignee: '', // optional
    clientId: '', // optional
    contactId: '', // optional
    contactName: '', // optional
    dueAt: '2026-01-01T12:00:00Z', // optional
    linkId: '', // optional
    linkKind: VisitsTasksCreateLinkKind::VISIT(), // optional
    note: '', // optional
    organizationId: '', // optional
    remindAt: '2026-01-01T12:00:00Z', // optional
    title: '', // optional
    version: 1, // optional
    idempotencyKey: '' // optional
);```

## visits-tasks-assign

Give a task to a person

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTasks;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTasks = new VisitsTasks($client);

$result = $visitsTasks->visitsTasksAssign(
    id: '',
    assignee: '',
    idempotencyKey: '' // optional
);```

## visits-tasks-done

Mark a task done

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTasks;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTasks = new VisitsTasks($client);

$result = $visitsTasks->visitsTasksDone(
    id: '',
    idempotencyKey: '' // optional
);```

## visits-tasks-reopen

Reopen a done task

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTasks;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTasks = new VisitsTasks($client);

$result = $visitsTasks->visitsTasksReopen(
    id: '',
    idempotencyKey: '' // optional
);```
