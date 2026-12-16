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

$result = $promotionsRedemptions->promotionsRedemptionsCommit(
    orderId: '',
    cartId: '', // optional
    contactId: '', // optional
    currency: '', // optional
    market: '', // optional
    orderNumber: '', // optional
    orderValue: 9.99, // optional
    organizationId: '', // optional
    promotions: [], // optional
    redeemedBy: '', // optional
    terms: [], // optional
    idempotencyKey: '' // optional
);```
