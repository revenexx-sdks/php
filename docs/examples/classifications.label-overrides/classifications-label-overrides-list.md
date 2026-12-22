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
