# visits.calendar

## visits-calendar-accounts

The Microsoft 365 calendar account

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsCalendar;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsCalendar = new VisitsCalendar($client);

$result = $visitsCalendar->visitsCalendarAccounts();
```

## visits-calendar-connect

Connect Microsoft 365 and prove the restriction

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsCalendar;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsCalendar = new VisitsCalendar($client);

$result = $visitsCalendar->visitsCalendarConnect(
    groupId: '',
    insideMailbox: '',
    outsideMailbox: '',
    connectionId: '', // optional
    groupName: '', // optional
    idempotencyKey: '' // optional
);```

## visits-calendar-disconnect

Stop calendar sync

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsCalendar;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsCalendar = new VisitsCalendar($client);

$result = $visitsCalendar->visitsCalendarDisconnect(
    id: '',
    idempotencyKey: '' // optional
);```

## visits-calendar-verify

Prove the restriction again

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsCalendar;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsCalendar = new VisitsCalendar($client);

$result = $visitsCalendar->visitsCalendarVerify(
    id: '',
    idempotencyKey: '' // optional
);```

## visits-calendar-busy

The caller's busy times

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsCalendar;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsCalendar = new VisitsCalendar($client);

$result = $visitsCalendar->visitsCalendarBusy(
    from: '2026-01-01T12:00:00Z', // optional
    to: '2026-01-01T12:00:00Z' // optional
);```
