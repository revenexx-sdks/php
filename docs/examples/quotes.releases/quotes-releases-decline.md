```php
<?php

use Revenexx\Client;
use Revenexx\Services\QuotesReleases;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotesReleases = new QuotesReleases($client);

$result = $quotesReleases->quotesReleasesDecline(
    id: '',
    reason: 'Above 15 % only with a frame agreement.',
    idempotencyKey: '' // optional
);```
