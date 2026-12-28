```php
<?php

use Revenexx\Client;
use Revenexx\Services\AdsPlatforms;
use Revenexx\Enums\PlatformAccountAddPlatform;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$adsPlatforms = new AdsPlatforms($client);

$result = $adsPlatforms->adsPlatformsAdd(
    externalAccountId: '',
    platform: PlatformAccountAddPlatform::GOOGLEADS(),
    idempotencyKey: '' // optional
);```
