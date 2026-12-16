```php
<?php

use Revenexx\Client;
use Revenexx\Services\CampaignsTouches;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaignsTouches = new CampaignsTouches($client);

$result = $campaignsTouches->campaignsTouchesIngest(
    touches: [],
    idempotencyKey: '' // optional
);```
