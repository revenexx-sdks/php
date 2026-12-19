```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\HelpAnchorsListSurface;
use Revenexx\Enums\HelpArticlesListStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsList(
    surface: HelpAnchorsListSurface::SHOP(), // optional
    status: HelpArticlesListStatus::DRAFT(), // optional
    key: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```
