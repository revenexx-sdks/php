```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;
use Revenexx\Enums\CreateImportFormat;
use Revenexx\Enums\CreateImportMode;
use Revenexx\Enums\CreateImportTarget;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->createImport(
    app: '',
    entity: '',
    objectKey: '',
    vendor: '',
    dryRun: true, // optional
    format: CreateImportFormat::CSV(), // optional
    keys: [], // optional
    maxRejects: 1, // optional
    mode: CreateImportMode::UPSERT(), // optional
    profileId: '', // optional
    target: CreateImportTarget::LIVE() // optional
);```
