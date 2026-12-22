# pipeline.vocabulary-values

## pipeline-vocabulary-values-list

The values of the lists

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineVocabularyValues;
use Revenexx\Enums\PipelineVocabularyValuesListVocabulary;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineVocabularyValues = new PipelineVocabularyValues($client);

$result = $pipelineVocabularyValues->pipelineVocabularyValuesList(
    vocabulary: PipelineVocabularyValuesListVocabulary::LOSTREASONS() // optional
);```

## pipeline-vocabulary-values-create

Add a value

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineVocabularyValues;
use Revenexx\Enums\ValueCreateVocabulary;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineVocabularyValues = new PipelineVocabularyValues($client);

$result = $pipelineVocabularyValues->pipelineVocabularyValuesCreate(
    code: '',
    labels: [],
    vocabulary: ValueCreateVocabulary::LOSTREASONS(),
    position: 1, // optional
    idempotencyKey: '' // optional
);```

## pipeline-vocabulary-values-delete

Delete an unused value

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineVocabularyValues;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineVocabularyValues = new PipelineVocabularyValues($client);

$result = $pipelineVocabularyValues->pipelineVocabularyValuesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## pipeline-vocabulary-values-update

Rename, reorder or switch off a value

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineVocabularyValues;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineVocabularyValues = new PipelineVocabularyValues($client);

$result = $pipelineVocabularyValues->pipelineVocabularyValuesUpdate(
    id: '',
    active: true, // optional
    labels: [], // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```
