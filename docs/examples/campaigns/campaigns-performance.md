```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;
use Revenexx\Enums\CampaignsPerformanceModel;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsPerformance(
    id: '',
    model: CampaignsPerformanceModel::FIRSTTOUCH() // optional
);```
