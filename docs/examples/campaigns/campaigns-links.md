```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsLinks(
    id: '',
    medium: '',
    url: '',
    content: '', // optional
    source: '', // optional
    term: '', // optional
    idempotencyKey: '' // optional
);```
