```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpProgressKind;
use Revenexx\Enums\HelpProgressState;
use Revenexx\Enums\HelpProgressSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyProgress(
    kind: HelpProgressKind::WELCOME(),
    ref: '',
    state: HelpProgressState::STARTED(),
    acting: true, // optional
    counts: true, // optional
    step: 1, // optional
    surface: HelpProgressSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```
