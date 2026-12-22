```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsLabelOverrides;
use Revenexx\Enums\ClassificationsLabelOverridesCreateKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsLabelOverrides = new ClassificationsLabelOverrides($client);

$result = $classificationsLabelOverrides->classificationsLabelOverridesCreate(
    code: 'EC000062',
    kind: ClassificationsLabelOverridesCreateKind::CLASS_(),
    labels: [
        'de' => 'Leuchte',
        'en' => 'Luminaire'
    ],
    system: 'ETIM',
    note: '', // optional
    idempotencyKey: '' // optional
);```
