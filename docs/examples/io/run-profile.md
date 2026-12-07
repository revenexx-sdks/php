```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->runProfile(
    id: '',
    dryRun: true, // optional
    markets: [], // optional
    objectKey: '' // optional
);```
