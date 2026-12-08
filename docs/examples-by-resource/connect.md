# connect

## connect-create-token

Get a provider token for one of the app's connections

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Connect;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$connect = new Connect($client);

$result = $connect->connectCreateToken(
    key: 'm365_calendar',
    scopes: [] // optional
);```
