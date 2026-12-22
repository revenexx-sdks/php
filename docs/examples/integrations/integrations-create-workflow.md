```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsCreateWorkflowBlobDefinitionVersion;
use Revenexx\Enums\IntegrationsCreateWorkflowExecutionMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreateWorkflow(
    blobDefinitionVersion: IntegrationsCreateWorkflowBlobDefinitionVersion::V0DRAFT(),
    name: '',
    active: true, // optional
    blob: [], // optional
    description: '', // optional
    executionMode: IntegrationsCreateWorkflowExecutionMode::ASYNCONLY(), // optional
    triggers: [] // optional
);```
