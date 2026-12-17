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
