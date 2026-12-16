```php
<?php

use Revenexx\Client;
use Revenexx\Services\PromotionsVouchers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotionsVouchers = new PromotionsVouchers($client);

$result = $promotionsVouchers->promotionsBatchesGenerate(
    id: '',
    count: 1,
    alphabet: '', // optional
    pattern: '', // optional
    requestRef: '', // optional
    usageLimit: 1, // optional
    idempotencyKey: '' // optional
);```
