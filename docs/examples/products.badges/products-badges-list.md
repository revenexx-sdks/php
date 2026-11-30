```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsBadges;
use Revenexx\Enums\ProductsBadgesListTone;
use Revenexx\Enums\RuleMatch;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsBadges = new ProductsBadges($client);

$result = $productsBadges->productsBadgesList(
    limit: 1, // optional
    offset: 1, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    code: 'sale', // optional
    labels: '{}', // optional
    tone: ProductsBadgesListTone::SALE(), // optional
    icon: 'tag-price-linear', // optional
    priority: 1, // optional
    rules: '{}', // optional
    ruleMatch: RuleMatch::ALL(), // optional
    active: true, // optional
    externalId: 'SALE', // optional
    externalRefs: '{}', // optional
    metadata: '{}', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z' // optional
);```
