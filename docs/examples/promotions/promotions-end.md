```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionEndRequestWhen;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEnd(
    id: '',
    at: '2026-01-01T12:00:00Z', // optional
    honourReservations: true, // optional
    when: PromotionEndRequestWhen::NOW(), // optional
    idempotencyKey: '' // optional
);```
