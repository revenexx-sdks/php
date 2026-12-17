```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsUsedValues;
use Revenexx\Enums\ClassificationsSystemsOptionsKind;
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
    kind: ClassificationsSystemsOptionsKind::CLASS_(), // optional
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
