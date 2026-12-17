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

$result = $pipelineOpportunities->pipelineOpportunitiesCreate(
    title: '',
    clientId: '', // optional
    contactId: '', // optional
    currency: '', // optional
    estimate: 9.99, // optional
    expectedCloseOn: '2026-01-01', // optional
    nextStep: '', // optional
    organizationId: '', // optional
    owner: '', // optional
    ownerName: '', // optional
    pipelineId: '', // optional
    source: '', // optional
    stageId: '', // optional
    idempotencyKey: '' // optional
);```
