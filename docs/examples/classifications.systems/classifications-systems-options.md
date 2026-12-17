```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsSystems;
use Revenexx\Enums\ClassificationsSystemsOptionsKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsSystems = new ClassificationsSystems($client);

$result = $classificationsSystems->classificationsSystemsOptions(
    system: 'ETIM',
    kind: ClassificationsSystemsOptionsKind::CLASS_(), // optional
    q: 'leuchte', // optional
    class: 'EC000062', // optional
    feature: 'EF000007', // optional
    limit: 1, // optional
    lang: 'de,en' // optional
);```
