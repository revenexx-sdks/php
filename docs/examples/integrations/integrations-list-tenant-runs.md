```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsListTenantRunsStatus;
use Revenexx\Enums\TriggerType;
use Revenexx\Enums\Sort;
use Revenexx\Enums\Direction;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListTenantRuns(
    status: [IntegrationsListTenantRunsStatus::PENDING()], // optional
    workflowId: 1, // optional
    since: '', // optional
    until: '', // optional
    page: 1, // optional
    perPage: 1, // optional
    triggerType: TriggerType::MANUAL(), // optional
    search: '', // optional
    sort: Sort::CREATEDAT(), // optional
    direction: Direction::ASC() // optional
);```
