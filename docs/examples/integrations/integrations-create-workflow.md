```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\BlobDefinitionVersion;
use Revenexx\Enums\ExecutionMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreateWorkflow(
    blobDefinitionVersion: BlobDefinitionVersion::V0DRAFT(),
    name: '',
    active: true, // optional
    blob: [], // optional
    description: '', // optional
    executionMode: ExecutionMode::ASYNCONLY(), // optional
    triggers: [] // optional
);```
