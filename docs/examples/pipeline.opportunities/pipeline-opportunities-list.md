```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;
use Revenexx\Enums\PipelineOpportunitiesListOrder;
use Revenexx\Enums\PipelineOpportunitiesListStatus;
use Revenexx\Enums\PipelineOpportunitiesListQueue;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesList(
    limit: 1, // optional
    offset: 1, // optional
    order: PipelineOpportunitiesListOrder::EXPECTEDCLOSEONASC(), // optional
    pipelineId: '', // optional
    stageId: '', // optional
    status: PipelineOpportunitiesListStatus::OPEN(), // optional
    owner: '', // optional
    organizationId: '', // optional
    contactId: '', // optional
    queue: PipelineOpportunitiesListQueue::OPEN(), // optional
    closeFrom: '2026-01-01', // optional
    closeTo: '2026-01-01' // optional
);```
