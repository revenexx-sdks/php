```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineStages;
use Revenexx\Enums\StageUpdateReachedBy;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineStages = new PipelineStages($client);

$result = $pipelineStages->pipelineStagesUpdate(
    id: '',
    stageId: '',
    active: true, // optional
    labels: [], // optional
    name: '', // optional
    probability: 1, // optional
    reachedBy: StageUpdateReachedBy::QUOTESENT(), // optional
    staleAfterDays: 1, // optional
    idempotencyKey: '' // optional
);```
