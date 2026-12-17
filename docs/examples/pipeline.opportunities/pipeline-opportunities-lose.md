```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesLose(
    id: '',
    baseVersion: 1, // optional
    lostNote: '', // optional
    lostReason: '', // optional
    stageId: '', // optional
    idempotencyKey: '' // optional
);```
