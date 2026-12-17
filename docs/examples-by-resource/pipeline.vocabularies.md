# pipeline.vocabularies

## pipeline-vocabularies-list

The value lists

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineVocabularies;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineVocabularies = new PipelineVocabularies($client);

$result = $pipelineVocabularies->pipelineVocabulariesList();
```

## pipeline-vocabularies-get

One value list

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineVocabularies;
use Revenexx\Enums\PipelineVocabulariesGetName;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineVocabularies = new PipelineVocabularies($client);

$result = $pipelineVocabularies->pipelineVocabulariesGet(
    name: PipelineVocabulariesGetName::LOSTREASONS()
);```
