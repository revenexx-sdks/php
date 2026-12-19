```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;
use Revenexx\Enums\HelpArticlesListAudience;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursUpdate(
    id: '',
    audience: HelpArticlesListAudience::EVERYONE(), // optional
    durationSeconds: 1, // optional
    key: '', // optional
    pages: [], // optional
    position: 1, // optional
    startPath: '', // optional
    summary: [], // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    title: [], // optional
    idempotencyKey: '' // optional
);```
