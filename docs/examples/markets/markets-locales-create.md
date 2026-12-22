```php
<?php

use Revenexx\Client;
use Revenexx\Services\Markets;
use Revenexx\Enums\MarketLocaleCreateRequestStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$markets = new Markets($client);

$result = $markets->marketsLocalesCreate(
    marketId: '',
    code: 'de-DE',
    country: 'DE', // optional
    isDefault: true, // optional
    language: 'de', // optional
    position: 0, // optional
    status: MarketLocaleCreateRequestStatus::ACTIVE(), // optional
    idempotencyKey: '' // optional
);```
