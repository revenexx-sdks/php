```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineStages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineStages = new PipelineStages($client);

$result = $pipelineStages->pipelineStagesOrder(
    id: '',
    stageIds: [],
    idempotencyKey: '' // optional
);```
