```php
<?php

use Revenexx\Client;
use Revenexx\Services\PromotionsRedemptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotionsRedemptions = new PromotionsRedemptions($client);

$result = $promotionsRedemptions->promotionsRedemptionsRevenue(
    from: '2026-11-01', // optional
    to: '2026-11-30' // optional
);```
