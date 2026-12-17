```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;
use Revenexx\Enums\Audience;
use Revenexx\Enums\CatalogTrashedMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsList(
    slug: 'sortimentskatalog', // optional
    section: 'Hauptkataloge', // optional
    audience: Audience::CUSTOMER(), // optional
    trashed: CatalogTrashedMode::EXCLUDE(), // optional
    limit: 50, // optional
    offset: 0 // optional
);```
