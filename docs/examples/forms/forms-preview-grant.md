```php
<?php

use Revenexx\Client;
use Revenexx\Services\Forms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$forms = new Forms($client);

$result = $forms->formsPreviewGrant(
    id: '',
    ttlHours: 72, // optional
    idempotencyKey: '' // optional
);```
