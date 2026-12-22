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
