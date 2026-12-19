```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyTour(
    key: '',
    surface: HelpAnchorsListSurface::SHOP(), // optional
    lang: '', // optional
    preview: '' // optional
);```
