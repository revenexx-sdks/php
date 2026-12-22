# help.anchors

## help-anchors-list

List anchors

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpAnchorsListState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsList(
    surface: HelpSurface::SHOP(), // optional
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
use Revenexx\Enums\HelpAnchorWriteSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsCreate(
    name: '',
    surface: HelpAnchorWriteSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## help-anchors-expected

List the anchors the live tours need

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\HelpSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsExpected(
    surface: HelpSurface::SHOP() // optional
);```

## help-anchors-report

Report what a check of the pages found

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\AnchorReportSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsReport(
    found: [], // optional
    missing: [], // optional
    surface: AnchorReportSurface::SHOP(), // optional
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
use Revenexx\Enums\HelpAnchorChangeSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsUpdate(
    id: '',
    name: '', // optional
    surface: HelpAnchorChangeSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```
