```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\HelpAnchorsListSurface;
use Revenexx\Enums\HelpAnchorsListState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsList(
    surface: HelpAnchorsListSurface::SHOP(), // optional
    state: HelpAnchorsListState::UNKNOWN(), // optional
    name: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```
