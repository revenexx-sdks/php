```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelinePipelines;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelinePipelines = new PipelinePipelines($client);

$result = $pipelinePipelines->pipelinePipelinesBoard(
    id: '',
    closed: true, // optional
    owner: '', // optional
    closeFrom: '2026-01-01', // optional
    closeTo: '2026-01-01', // optional
    stageId: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    flat: true // optional
);```
