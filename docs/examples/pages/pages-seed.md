```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\SeedRequestMode;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesSeed(
    actor: [], // optional
    library: [], // optional
    menus: [], // optional
    mode: SeedRequestMode::FILL(), // optional
    pages: [], // optional
    settings: [], // optional
    site: PageSite::SHOP(), // optional
    idempotencyKey: '' // optional
);```
