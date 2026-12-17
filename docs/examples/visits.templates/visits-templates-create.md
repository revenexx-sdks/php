```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsTemplatesCreate(
    code: '',
    name: '',
    active: true, // optional
    fields: [], // optional
    isDefault: true, // optional
    labels: [], // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```
