# classifications.hidden

## classifications-hidden-list

List hidden entries

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsHidden;
use Revenexx\Enums\ClassificationsHiddenListKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsHidden = new ClassificationsHidden($client);

$result = $classificationsHidden->classificationsHiddenList(
    id: '', // optional
    system: '', // optional
    kind: ClassificationsHiddenListKind::CLASS_(), // optional
    code: '', // optional
    classCode: '', // optional
    featureCode: '', // optional
    note: '', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## classifications-hidden-create

Hide a class, feature or value

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsHidden;
use Revenexx\Enums\ClassificationsHiddenCreateKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsHidden = new ClassificationsHidden($client);

$result = $classificationsHidden->classificationsHiddenCreate(
    code: 'EV000081',
    kind: ClassificationsHiddenCreateKind::CLASS_(),
    system: 'ETIM',
    classCode: '', // optional
    featureCode: '', // optional
    note: '', // optional
    idempotencyKey: '' // optional
);```

## classifications-hidden-delete

Remove one of the hidden entries

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsHidden;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsHidden = new ClassificationsHidden($client);

$result = $classificationsHidden->classificationsHiddenDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## classifications-hidden-get

Read one of the hidden entries

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsHidden;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsHidden = new ClassificationsHidden($client);

$result = $classificationsHidden->classificationsHiddenGet(
    id: ''
);```
