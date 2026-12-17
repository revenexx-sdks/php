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
