```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsMappings;
use Revenexx\Enums\ClassificationsMappingsUpdateRelation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsMappings = new ClassificationsMappings($client);

$result = $classificationsMappings->classificationsMappingsUpdate(
    id: '',
    note: '', // optional
    relation: ClassificationsMappingsUpdateRelation::EXACT(), // optional
    idempotencyKey: '' // optional
);```
