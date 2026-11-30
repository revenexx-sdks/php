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

$result = $auth->authRemoveDevice(
    token: 'f1d2c3b4a5'
);```
