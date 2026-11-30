```php
<?php

use Revenexx\Client;
use Revenexx\Services\Auth;
use Revenexx\Enums\AuthRegisterDevicePlatform;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$auth = new Auth($client);

$result = $auth->authRegisterDevice(
    platform: AuthRegisterDevicePlatform::IOS(),
    token: 'f1d2c3b4a5',
    deviceId: '8F3A-11', // optional
    locale: 'de-DE' // optional
);```
