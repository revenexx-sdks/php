# classifications.label-overrides

## classifications-label-overrides-list

List own labels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsLabelOverrides;
use Revenexx\Enums\ClassificationsLabelOverridesListKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsLabelOverrides = new ClassificationsLabelOverrides($client);

$result = $classificationsLabelOverrides->classificationsLabelOverridesList(
    id: '', // optional
    system: '', // optional
    kind: ClassificationsLabelOverridesListKind::CLASS_(), // optional
    code: '', // optional
    note: '', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## classifications-label-overrides-create

Give a class, feature or value an own label

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsLabelOverrides;
use Revenexx\Enums\ClassificationsLabelOverridesCreateKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsLabelOverrides = new ClassificationsLabelOverrides($client);

$result = $classificationsLabelOverrides->classificationsLabelOverridesCreate(
    code: 'EC000062',
    kind: ClassificationsLabelOverridesCreateKind::CLASS_(),
    labels: [
        'de' => 'Leuchte',
        'en' => 'Luminaire'
    ],
    system: 'ETIM',
    note: '', // optional
    idempotencyKey: '' // optional
);```

## classifications-label-overrides-delete

Remove one of the own labels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsLabelOverrides;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsLabelOverrides = new ClassificationsLabelOverrides($client);

$result = $classificationsLabelOverrides->classificationsLabelOverridesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## classifications-label-overrides-get

Read one of the own labels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsLabelOverrides;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsLabelOverrides = new ClassificationsLabelOverrides($client);

$result = $classificationsLabelOverrides->classificationsLabelOverridesGet(
    id: ''
);```

## classifications-label-overrides-update

Change an own label

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsLabelOverrides;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsLabelOverrides = new ClassificationsLabelOverrides($client);

$result = $classificationsLabelOverrides->classificationsLabelOverridesUpdate(
    id: '',
    labels: [
        'de' => 'Leuchte',
        'en' => 'Luminaire'
    ], // optional
    note: '', // optional
    idempotencyKey: '' // optional
);```
