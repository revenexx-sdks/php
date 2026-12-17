```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsCustomFeatures;
use Revenexx\Enums\DataType;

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
    dataType: DataType::SELECT(), // optional
    labels: [
        'de' => 'Leuchte',
        'en' => 'Luminaire'
    ], // optional
    sort: 1, // optional
    unit: '', // optional
    idempotencyKey: '' // optional
);```
