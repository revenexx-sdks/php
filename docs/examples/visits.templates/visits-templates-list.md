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

$result = $visitsTemplates->visitsTemplatesList(
    limit: 1, // optional
    offset: 1, // optional
    active: true, // optional
    code: '' // optional
);```
