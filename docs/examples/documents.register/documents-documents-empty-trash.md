```php
<?php

use Revenexx\Client;
use Revenexx\Services\DocumentsRegister;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$documentsRegister = new DocumentsRegister($client);

$result = $documentsRegister->documentsDocumentsEmptyTrash(
    data: [],
    idempotencyKey: '' // optional
);```
