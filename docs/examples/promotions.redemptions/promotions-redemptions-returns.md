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

$result = $promotionsRedemptions->promotionsRedemptionsReturns(
    orderId: '',
    all: true, // optional
    lines: [], // optional
    remainingAmounts: [], // optional
    remainingLines: [], // optional
    returnRef: '', // optional
    idempotencyKey: '' // optional
);```
