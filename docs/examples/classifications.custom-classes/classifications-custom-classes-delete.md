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

$result = $classificationsCustomClasses->classificationsCustomClassesDelete(
    id: '',
    idempotencyKey: '' // optional
);```
