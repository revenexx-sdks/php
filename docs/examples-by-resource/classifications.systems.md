# classifications.systems

## classifications-systems-classes

Search the classes of a standard, adapted for this tenant

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsSystems;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsSystems = new ClassificationsSystems($client);

$result = $classificationsSystems->classificationsSystemsClasses(
    system: 'ETIM',
    q: 'leuchte', // optional
    parent: 'EG000017', // optional
    kind: 'class', // optional
    release: '10.0', // optional
    lang: 'de,en', // optional
    page: 1, // optional
    perPage: 1, // optional
    includeHidden: true // optional
);```

## classifications-systems-classes-batch

Read many classes of a standard at once, adapted, for an import

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsSystems;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsSystems = new ClassificationsSystems($client);

$result = $classificationsSystems->classificationsSystemsClassesBatch(
    system: 'ETIM',
    codes: [], // optional
    includeHidden: true, // optional
    languages: [], // optional
    release: '', // optional
    idempotencyKey: '' // optional
);```

## classifications-systems-class

Read one class with its features and allowed values, adapted

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsSystems;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsSystems = new ClassificationsSystems($client);

$result = $classificationsSystems->classificationsSystemsClass(
    system: 'ETIM',
    classCode: 'EC000062',
    release: '10.0', // optional
    lang: 'de,en', // optional
    includeHidden: true // optional
);```

## classifications-systems-values

Search the values a class allows for one feature

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsSystems;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsSystems = new ClassificationsSystems($client);

$result = $classificationsSystems->classificationsSystemsValues(
    system: 'ETIM',
    classCode: 'EC000062',
    featureCode: 'EF000007',
    q: 'rot', // optional
    limit: 1, // optional
    offset: 1, // optional
    release: '10.0', // optional
    lang: 'de,en', // optional
    includeHidden: true // optional
);```

## classifications-systems-options

Offer the codes of a standard as choices, searched by code or name

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsSystems;
use Revenexx\Enums\ClassificationsSystemsOptionsKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsSystems = new ClassificationsSystems($client);

$result = $classificationsSystems->classificationsSystemsOptions(
    system: 'ETIM',
    kind: ClassificationsSystemsOptionsKind::CLASS_(), // optional
    q: 'leuchte', // optional
    class: 'EC000062', // optional
    feature: 'EF000007', // optional
    limit: 1, // optional
    lang: 'de,en' // optional
);```

## classifications-systems-resolve

Resolve many codes of a standard at once, and record them in the lookup table

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsSystems;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsSystems = new ClassificationsSystems($client);

$result = $classificationsSystems->classificationsSystemsResolve(
    system: 'ETIM',
    classes: [], // optional
    features: [], // optional
    languages: [], // optional
    release: '', // optional
    units: [], // optional
    values: [], // optional
    idempotencyKey: '' // optional
);```
