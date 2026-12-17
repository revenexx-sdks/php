```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsMaterials;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsMaterials = new DocumentsMaterials($client);

$result = $documentsMaterials->documentsMaterialSharesList(
    materialId: '', // optional
    organizationId: '', // optional
    limit: 50, // optional
    offset: 0 // optional
);```
