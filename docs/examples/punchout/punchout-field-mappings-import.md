```php
<?php

use Revenexx\Client;
use Revenexx\Services\Punchout;
use Revenexx\Enums\PunchoutFieldMappingImportRequestProtocol;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$punchout = new Punchout($client);

$result = $punchout->punchoutFieldMappingsImport(
    accountId: '',
    configuration: [],
    protocol: PunchoutFieldMappingImportRequestProtocol::OCI(), // optional
    idempotencyKey: '' // optional
);```
