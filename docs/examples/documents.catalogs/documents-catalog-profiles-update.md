```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogProfilesUpdate(
    id: '',
    isDefault: true, // optional
    patterns: [
        '### ### ##'
    ], // optional
    title: 'Standardkataloge', // optional
    idempotencyKey: '' // optional
);```
