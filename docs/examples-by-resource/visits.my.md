# visits.my

## visits-agenda-day

The caller's agenda for a day

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsMy;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsMy = new VisitsMy($client);

$result = $visitsMy->visitsAgendaDay(
    date: '2026-01-01' // optional
);```

## visits-my-recording

What is recorded about me

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsMy;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsMy = new VisitsMy($client);

$result = $visitsMy->visitsMyRecording();
```
