```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;
use Revenexx\Enums\UpdateProfileDirection;
use Revenexx\Enums\UpdateProfileFormat;
use Revenexx\Enums\UpdateProfileApplyMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->updateProfile(
    id: '',
    app: '',
    direction: UpdateProfileDirection::IMPORT(),
    entity: '',
    format: UpdateProfileFormat::CSV(),
    name: '',
    vendor: '',
    applyMode: UpdateProfileApplyMode::UPSERT(), // optional
    mapping: [], // optional
    markets: [], // optional
    options: [] // optional
);```
