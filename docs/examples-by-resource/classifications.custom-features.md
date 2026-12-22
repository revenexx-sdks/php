# classifications.custom-features

## classifications-custom-features-list

List own features

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomFeatures;
use Revenexx\Enums\ClassificationsCustomFeaturesListDataType;
use Revenexx\Enums\ClassificationsCustomFeaturesListOrigin;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomFeatures = new ClassificationsCustomFeatures($client);

$result = $classificationsCustomFeatures->classificationsCustomFeaturesList(
    id: '', // optional
    system: '', // optional
    classCode: '', // optional
    code: '', // optional
    dataType: ClassificationsCustomFeaturesListDataType::SELECT(), // optional
    unit: '', // optional
    unitSymbol: '', // optional
    origin: ClassificationsCustomFeaturesListOrigin::OWN(), // optional
    sort: 1, // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## classifications-custom-features-create

Add an own feature to a class

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomFeatures;
use Revenexx\Enums\ClassificationsCustomFeaturesCreateDataType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomFeatures = new ClassificationsCustomFeatures($client);

$result = $classificationsCustomFeatures->classificationsCustomFeaturesCreate(
    classCode: 'EC000062',
    code: 'X-FINISH',
    system: 'ETIM',
    allowedValues: [], // optional
    dataType: ClassificationsCustomFeaturesCreateDataType::SELECT(), // optional
    labels: [
        'de' => 'Leuchte',
        'en' => 'Luminaire'
    ], // optional
    sort: 1, // optional
    unit: '', // optional
    idempotencyKey: '' // optional
);```

## classifications-custom-features-batch

Add many own features at once

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomFeatures;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomFeatures = new ClassificationsCustomFeatures($client);

$result = $classificationsCustomFeatures->classificationsCustomFeaturesBatch(
    items: [],
    idempotencyKey: '' // optional
);```

## classifications-custom-features-delete

Remove one of the own features

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomFeatures;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomFeatures = new ClassificationsCustomFeatures($client);

$result = $classificationsCustomFeatures->classificationsCustomFeaturesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## classifications-custom-features-get

Read one of the own features

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomFeatures;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomFeatures = new ClassificationsCustomFeatures($client);

$result = $classificationsCustomFeatures->classificationsCustomFeaturesGet(
    id: ''
);```

## classifications-custom-features-update

Change an own feature

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomFeatures;
use Revenexx\Enums\ClassificationsCustomFeaturesUpdateDataType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsCustomFeatures = new ClassificationsCustomFeatures($client);

$result = $classificationsCustomFeatures->classificationsCustomFeaturesUpdate(
    id: '',
    allowedValues: [], // optional
    dataType: ClassificationsCustomFeaturesUpdateDataType::SELECT(), // optional
    labels: [
        'de' => 'Leuchte',
        'en' => 'Luminaire'
    ], // optional
    sort: 1, // optional
    unit: '', // optional
    idempotencyKey: '' // optional
);```
