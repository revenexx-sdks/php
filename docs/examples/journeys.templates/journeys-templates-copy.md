```php
<?php

use Revenexx\Client;
use Revenexx\Services\JourneysTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeysTemplates = new JourneysTemplates($client);

$result = $journeysTemplates->journeysTemplatesCopy(
    code: '',
    campaignRef: '', // optional
    name: '', // optional
    idempotencyKey: '' // optional
);```
