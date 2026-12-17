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

$result = $pipelineOpportunities->pipelineOpportunitiesAssign(
    id: '',
    owner: '',
    baseVersion: 1, // optional
    ownerName: '', // optional
    idempotencyKey: '' // optional
);```
