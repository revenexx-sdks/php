```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsUpdateWorkflowBlobDefinitionVersion;
use Revenexx\Enums\IntegrationsUpdateWorkflowExecutionMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsUpdateWorkflow(
    id: '',
    active: true,
    blobDefinitionVersion: IntegrationsUpdateWorkflowBlobDefinitionVersion::V0DRAFT(),
    executionMode: IntegrationsUpdateWorkflowExecutionMode::ASYNCONLY(),
    name: '',
    blob: [], // optional
    description: '', // optional
    triggers: [] // optional
);```
