```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\HelpChecklistWriteSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsCreate(
    key: '',
    title: [],
    surface: HelpChecklistWriteSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```
