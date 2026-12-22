```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;
use Revenexx\Enums\LoyaltyProgramsNearNextTierOrder;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsNearNextTier(
    id: '',
    period: '2026', // optional
    gap: 5000, // optional
    limit: 50, // optional
    offset: 0, // optional
    order: LoyaltyProgramsNearNextTierOrder::GAPASC() // optional
);```
