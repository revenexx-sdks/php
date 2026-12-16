# quotes.releases

## quotes-releases-request

Ask for a discount above the own limit to be released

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

$result = $quotesReleases->quotesReleasesRequest(
    id: '',
    note: 'Competitor offered 18 %; three-year frame agreement in view.', // optional
    idempotencyKey: '' // optional
);```

## quotes-releases-list

List discount release requests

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

$result = $quotesReleases->quotesReleasesList(
    status: 'requested', // optional
    quoteId: '', // optional
    organizationId: '', // optional
    requestedBy: 'rep:VK-04711', // optional
    decidedBy: 'rep:VL-0001', // optional
    limit: 50, // optional
    offset: 0 // optional
);```

## quotes-releases-get

Read one discount release request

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

$result = $quotesReleases->quotesReleasesGet(
    id: ''
);```

## quotes-releases-decline

Decline a discount release, with a reason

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

## quotes-releases-release

Release a discount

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

$result = $quotesReleases->quotesReleasesRelease(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```
