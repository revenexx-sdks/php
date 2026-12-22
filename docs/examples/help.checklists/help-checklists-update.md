```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\HelpChecklistChangeSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsUpdate(
    id: '',
    key: '', // optional
    surface: HelpChecklistChangeSurface::SHOP(), // optional
    title: [], // optional
    idempotencyKey: '' // optional
);```
