```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsMappings;
use Revenexx\Enums\ClassificationsHiddenListKind;
use Revenexx\Enums\Relation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsMappings = new ClassificationsMappings($client);

$result = $classificationsMappings->classificationsMappingsList(
    id: '', // optional
    kind: ClassificationsHiddenListKind::CLASS_(), // optional
    fromSystem: '', // optional
    fromCode: '', // optional
    toSystem: '', // optional
    toCode: '', // optional
    relation: Relation::EXACT(), // optional
    note: '', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```
