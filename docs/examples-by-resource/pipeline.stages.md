# pipeline.stages

## pipeline-stages-create

Add an open stage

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

## pipeline-stages-order

Reorder the open stages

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

## pipeline-stages-delete

Delete an unused open stage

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

$result = $pipelineStages->pipelineStagesDelete(
    id: '',
    stageId: '',
    idempotencyKey: '' // optional
);```

## pipeline-stages-update

Change a stage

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
