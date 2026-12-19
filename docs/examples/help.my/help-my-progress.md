```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpMyProgressKind;
use Revenexx\Enums\HelpMyProgressState;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyProgress(
    kind: HelpMyProgressKind::WELCOME(),
    ref: '',
    state: HelpMyProgressState::STARTED(),
    acting: true, // optional
    counts: true, // optional
    step: 1, // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```
