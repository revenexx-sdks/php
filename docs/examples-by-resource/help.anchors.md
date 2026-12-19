# help.anchors

## help-anchors-list

List anchors

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\HelpAnchorsListSurface;
use Revenexx\Enums\HelpAnchorsListState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsList(
    surface: HelpAnchorsListSurface::SHOP(), // optional
    state: HelpAnchorsListState::UNKNOWN(), // optional
    name: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## help-anchors-create

Create an anchor

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsCreate(
    name: '',
    surface: HelpAnchorsListSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## help-anchors-expected

List the anchors the live tours need

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsExpected(
    surface: HelpAnchorsListSurface::SHOP() // optional
);```

## help-anchors-report

Report what a check of the pages found

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsReport(
    found: [], // optional
    missing: [], // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## help-anchors-delete

Delete an anchor

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## help-anchors-get

Read one anchor

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsGet(
    id: ''
);```

## help-anchors-update

Change an anchor

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsUpdate(
    id: '',
    name: '', // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```
