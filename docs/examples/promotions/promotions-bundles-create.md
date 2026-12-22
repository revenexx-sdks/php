```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionBundleWriteAllocation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsBundlesCreate(
    name: '',
    promotionId: '',
    allocation: PromotionBundleWriteAllocation::BESTFORBUYER(), // optional
    maxPerCart: 1, // optional
    selectors: null, // optional
    unitsRequired: 1, // optional
    idempotencyKey: '' // optional
);```
