```php
<?php

use Revenexx\Client;
use Revenexx\Services\QuotesPricing;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotesPricing = new QuotesPricing($client);

$result = $quotesPricing->quotesPricingFollowUp(
    id: '',
    assignee: 'VK-04711', // optional
    followUpAt: '2026-10-25', // optional
    idempotencyKey: '' // optional
);```
