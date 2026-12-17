# classifications.custom-classes

## classifications-custom-classes-list

List own classes

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomClasses;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomClasses = new ClassificationsCustomClasses($client);

$result = $classificationsCustomClasses->classificationsCustomClassesList(
    id: '', // optional
    system: '', // optional
    code: '', // optional
    parentCode: '', // optional
    kind: '', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## classifications-custom-classes-create

Add an own class inside a standard

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomClasses;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomClasses = new ClassificationsCustomClasses($client);

$result = $classificationsCustomClasses->classificationsCustomClassesCreate(
    code: 'X-LAMP-01',
    labels: [
        'de' => 'Leuchte',
        'en' => 'Luminaire'
    ],
    parentCode: 'EG000017',
    system: 'ETIM',
    definitions: [], // optional
    kind: 'class', // optional
    synonyms: [], // optional
    idempotencyKey: '' // optional
);```

## classifications-custom-classes-delete

Remove one of the own classes

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomClasses;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomClasses = new ClassificationsCustomClasses($client);

$result = $classificationsCustomClasses->classificationsCustomClassesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## classifications-custom-classes-get

Read one of the own classes

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomClasses;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomClasses = new ClassificationsCustomClasses($client);

$result = $classificationsCustomClasses->classificationsCustomClassesGet(
    id: ''
);```

## classifications-custom-classes-update

Change an own class

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomClasses;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomClasses = new ClassificationsCustomClasses($client);

$result = $classificationsCustomClasses->classificationsCustomClassesUpdate(
    id: '',
    definitions: [], // optional
    kind: '', // optional
    labels: [
        'de' => 'Leuchte',
        'en' => 'Luminaire'
    ], // optional
    parentCode: '', // optional
    synonyms: [], // optional
    idempotencyKey: '' // optional
);```
