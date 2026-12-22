```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpMyGetActing;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyGet(
    surface: HelpSurface::SHOP(), // optional
    lang: '', // optional
    acting: HelpMyGetActing::_0() // optional
);```
