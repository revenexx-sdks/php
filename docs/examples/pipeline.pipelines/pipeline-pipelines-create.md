```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelinePipelines;
use Revenexx\Enums\ValueBasis;
use Revenexx\Enums\WonRule;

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
    valueBasis: ValueBasis::GOODSNET(), // optional
    wonRule: WonRule::QUOTEACCEPTED(), // optional
    idempotencyKey: '' // optional
);```
