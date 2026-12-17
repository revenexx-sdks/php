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

$result = $classificationsMappings->classificationsMappingsCreate(
    fromCode: 'EC000062',
    fromSystem: 'ETIM',
    toCode: '39111800',
    toSystem: 'UNSPSC',
    kind: ClassificationsHiddenListKind::CLASS_(), // optional
    note: '', // optional
    relation: Relation::EXACT(), // optional
    idempotencyKey: '' // optional
);```
