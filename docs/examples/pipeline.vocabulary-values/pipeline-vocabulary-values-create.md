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
