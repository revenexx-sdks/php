# classifications.used-values

## classifications-used-values-list

List the codes this tenant uses, with their labels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsUsedValues;
use Revenexx\Enums\ClassificationsUsedValuesListKind;
use Revenexx\Enums\ClassificationsUsedValuesListOrigin;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsUsedValues = new ClassificationsUsedValues($client);

$result = $classificationsUsedValues->classificationsUsedValuesList(
    id: '', // optional
    system: '', // optional
    kind: ClassificationsUsedValuesListKind::CLASS_(), // optional
    code: '', // optional
    origin: ClassificationsUsedValuesListOrigin::STANDARD(), // optional
    dataType: '', // optional
    symbol: '', // optional
    release: '', // optional
    verified: true, // optional
    missing: true, // optional
    checkedAt: '2026-01-01T12:00:00Z', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## classifications-used-values-verify

Settle the codes recorded while the standards could not be reached

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsUsedValues;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsUsedValues = new ClassificationsUsedValues($client);

$result = $classificationsUsedValues->classificationsUsedValuesVerify(
    idempotencyKey: '' // optional
);```

## classifications-used-values-remove

Remove a code the tenant no longer uses from the lookup table

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsUsedValues;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsUsedValues = new ClassificationsUsedValues($client);

$result = $classificationsUsedValues->classificationsUsedValuesRemove(
    id: '',
    idempotencyKey: '' // optional
);```

## classifications-used-values-get

Read one code of the lookup table

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsUsedValues;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsUsedValues = new ClassificationsUsedValues($client);

$result = $classificationsUsedValues->classificationsUsedValuesGet(
    id: ''
);```
