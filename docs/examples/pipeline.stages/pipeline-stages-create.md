```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineStages;
use Revenexx\Enums\StageCreateReachedBy;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineStages = new PipelineStages($client);

$result = $pipelineStages->pipelineStagesCreate(
    id: '',
    name: '',
    probability: 1,
    labels: [], // optional
    position: 1, // optional
    reachedBy: StageCreateReachedBy::QUOTESENT(), // optional
    staleAfterDays: 1, // optional
    idempotencyKey: '' // optional
);```
