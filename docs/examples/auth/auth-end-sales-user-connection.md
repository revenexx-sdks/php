```php
<?php

use Revenexx\Client;
use Revenexx\Services\Auth;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$auth = new Auth($client);

$result = $auth->authEndSalesUserConnection(
    id: 'Zt3m0Qx9hV2kL8pRa1cB4w',
    xRevenexxSalesUserId: '6650f0c2a1b2c3d4e5f6', // optional
    xRevenexxSalesSessionId: '6650f0d9a1b2c3d4e5f7' // optional
);```
