```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsStatus;
use Revenexx\Enums\IntegrationsTriggerType;
use Revenexx\Enums\IntegrationsSort;
use Revenexx\Enums\IntegrationsDirection;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListRuns(
    workflowId: '',
    page: 1, // optional
    perPage: 1, // optional
    status: [IntegrationsStatus::PENDING()], // optional
    triggerType: IntegrationsTriggerType::MANUAL(), // optional
    sort: IntegrationsSort::CREATEDAT(), // optional
    direction: IntegrationsDirection::ASC(), // optional
    workflowIdQuery: '', // optional
    since: '', // optional
    until: '', // optional
    search: '' // optional
);```
