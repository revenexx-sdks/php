# pipeline.pipelines

## pipeline-pipelines-seed

Seed the default pipeline and the loss reasons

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

$result = $pipelinePipelines->pipelinePipelinesSeed(
    idempotencyKey: '' // optional
);```

## pipeline-pipelines-list

List pipelines with their stages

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

$result = $pipelinePipelines->pipelinePipelinesList(
    active: true // optional
);```

## pipeline-pipelines-create

Create a pipeline

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelinePipelines;
use Revenexx\Enums\PipelineCreateValueBasis;
use Revenexx\Enums\PipelineCreateWonRule;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelinePipelines = new PipelinePipelines($client);

$result = $pipelinePipelines->pipelinePipelinesCreate(
    name: '',
    code: '', // optional
    defaultCurrency: '', // optional
    description: '', // optional
    isDefault: true, // optional
    labels: [], // optional
    position: 1, // optional
    stages: [], // optional
    staleAfterDays: 1, // optional
    valueBasis: PipelineCreateValueBasis::GOODSNET(), // optional
    wonRule: PipelineCreateWonRule::QUOTEACCEPTED(), // optional
    idempotencyKey: '' // optional
);```

## pipeline-pipelines-delete

Delete an unused pipeline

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

$result = $pipelinePipelines->pipelinePipelinesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## pipeline-pipelines-get

Read one pipeline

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

$result = $pipelinePipelines->pipelinePipelinesGet(
    id: ''
);```

## pipeline-pipelines-update

Change a pipeline

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelinePipelines;
use Revenexx\Enums\PipelineUpdateValueBasis;
use Revenexx\Enums\PipelineUpdateWonRule;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelinePipelines = new PipelinePipelines($client);

$result = $pipelinePipelines->pipelinePipelinesUpdate(
    id: '',
    active: true, // optional
    defaultCurrency: '', // optional
    description: '', // optional
    isDefault: true, // optional
    labels: [], // optional
    name: '', // optional
    position: 1, // optional
    staleAfterDays: 1, // optional
    valueBasis: PipelineUpdateValueBasis::GOODSNET(), // optional
    wonRule: PipelineUpdateWonRule::QUOTEACCEPTED(), // optional
    idempotencyKey: '' // optional
);```

## pipeline-pipelines-board

The board of one pipeline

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
