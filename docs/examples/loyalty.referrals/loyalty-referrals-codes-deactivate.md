```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyReferrals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyReferrals = new LoyaltyReferrals($client);

$result = $loyaltyReferrals->loyaltyReferralsCodesDeactivate(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```
