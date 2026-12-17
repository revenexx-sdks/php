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
