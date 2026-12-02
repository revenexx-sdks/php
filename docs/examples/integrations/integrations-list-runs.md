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

$result = $integrations->integrationsListRuns(
    workflowId: '',
    page: 1, // optional
    perPage: 1, // optional
    status: [IntegrationsListTenantRunsStatus::PENDING()], // optional
    triggerType: TriggerType::MANUAL(), // optional
    sort: Sort::CREATEDAT(), // optional
    direction: Direction::ASC(), // optional
    workflowIdQuery: '', // optional
    since: '', // optional
    until: '', // optional
    search: '' // optional
);```
