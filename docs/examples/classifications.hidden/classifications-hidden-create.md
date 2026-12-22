```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsHidden;
use Revenexx\Enums\ClassificationsHiddenCreateKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsHidden = new ClassificationsHidden($client);

$result = $classificationsHidden->classificationsHiddenCreate(
    code: 'EV000081',
    kind: ClassificationsHiddenCreateKind::CLASS_(),
    system: 'ETIM',
    classCode: '', // optional
    featureCode: '', // optional
    note: '', // optional
    idempotencyKey: '' // optional
);```
