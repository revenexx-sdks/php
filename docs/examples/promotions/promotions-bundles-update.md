```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionBundlePatchAllocation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsBundlesUpdate(
    id: '',
    allocation: PromotionBundlePatchAllocation::BESTFORBUYER(), // optional
    maxPerCart: 1, // optional
    name: '', // optional
    promotionId: '', // optional
    selectors: null, // optional
    unitsRequired: 1, // optional
    idempotencyKey: '' // optional
);```
