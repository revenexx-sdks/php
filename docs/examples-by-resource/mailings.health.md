# mailings.health

## mailings-health-read

Read the sending health of the last 30 days

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsHealth;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsHealth = new MailingsHealth($client);

$result = $mailingsHealth->mailingsHealthRead();
```

## mailings-health-summary

Read this app's part of the marketing start page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsHealth;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsHealth = new MailingsHealth($client);

$result = $mailingsHealth->mailingsHealthSummary(
    lang: Lang::DE(), // optional
    from: '2026-01-01', // optional
    to: '2026-01-01' // optional
);```
