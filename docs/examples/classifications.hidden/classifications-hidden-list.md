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
