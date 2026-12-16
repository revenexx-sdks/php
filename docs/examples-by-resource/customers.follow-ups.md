# customers.follow-ups

## customers-contact-events-update

Change the follow-up of a timeline entry

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersFollowUps;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersFollowUps = new CustomersFollowUps($client);

$result = $customersFollowUps->customersContactEventsUpdate(
    id: '',
    assignee: 'VK-04711', // optional
    doneAt: '2026-01-01T12:00:00Z', // optional
    dueAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## customers-contact-events-done

Mark a follow-up done

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersFollowUps;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersFollowUps = new CustomersFollowUps($client);

$result = $customersFollowUps->customersContactEventsDone(
    id: '',
    idempotencyKey: '' // optional
);```
