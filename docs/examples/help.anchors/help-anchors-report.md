```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpAnchors;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpAnchors = new HelpAnchors($client);

$result = $helpAnchors->helpAnchorsReport(
    found: [], // optional
    missing: [], // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```
