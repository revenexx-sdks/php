# classifications.releases

## classifications-releases-switches

List the release switches and their progress

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsReleases;
use Revenexx\Enums\ClassificationsReleasesSwitchesStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsReleases = new ClassificationsReleases($client);

$result = $classificationsReleases->classificationsReleasesSwitches(
    id: '', // optional
    system: '', // optional
    fromRelease: '', // optional
    toRelease: '', // optional
    status: ClassificationsReleasesSwitchesStatus::RUNNING(), // optional
    total: 1, // optional
    cursor: 1, // optional
    written: 1, // optional
    already: 1, // optional
    skipped: 1, // optional
    failed: 1, // optional
    lastError: '', // optional
    startedBy: '', // optional
    finishedAt: '2026-01-01T12:00:00Z', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## classifications-releases-switch-get

Read one release switch

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsReleases;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsReleases = new ClassificationsReleases($client);

$result = $classificationsReleases->classificationsReleasesSwitchGet(
    id: ''
);```

## classifications-releases-continue

Go on with a running release switch now

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsReleases;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsReleases = new ClassificationsReleases($client);

$result = $classificationsReleases->classificationsReleasesContinue(
    id: '',
    idempotencyKey: '' // optional
);```

## classifications-releases-stop

Stop a running release switch

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsReleases;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsReleases = new ClassificationsReleases($client);

$result = $classificationsReleases->classificationsReleasesStop(
    id: '',
    idempotencyKey: '' // optional
);```

## classifications-releases-compare

Compare two releases of a standard, with the tenant's products per class

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsReleases;
use Revenexx\Enums\ClassificationsReleasesCompareKind;
use Revenexx\Enums\ClassificationsReleasesCompareChange;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsReleases = new ClassificationsReleases($client);

$result = $classificationsReleases->classificationsReleasesCompare(
    system: 'ETIM',
    from: '9.0', // optional
    to: '10.0', // optional
    kind: ClassificationsReleasesCompareKind::CLASSES(), // optional
    change: ClassificationsReleasesCompareChange::NEW(), // optional
    q: '', // optional
    lang: '', // optional
    page: 1, // optional
    perPage: 1 // optional
);```

## classifications-releases-switch

Move the products of one release to another: write the new class as derived beside the old

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsReleases;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsReleases = new ClassificationsReleases($client);

$result = $classificationsReleases->classificationsReleasesSwitch(
    system: 'ETIM',
    from: '',
    to: '',
    idempotencyKey: '' // optional
);```
