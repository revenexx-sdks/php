```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsCatalogs;
use Revenexx\Enums\Audience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsCatalogs = new DocumentsCatalogs($client);

$result = $documentsCatalogs->documentsCatalogsMarks(
    id: '',
    pages: '50-51',
    audience: Audience::CUSTOMER() // optional
);```
