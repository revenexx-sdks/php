```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpAnchorsListSurface;
use Revenexx\Enums\Acting;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyGet(
    surface: HelpAnchorsListSurface::SHOP(), // optional
    lang: '', // optional
    acting: Acting::_0() // optional
);```
