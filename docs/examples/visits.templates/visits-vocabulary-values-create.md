```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;
use Revenexx\Enums\VisitsVocabularyValuesListVocabulary;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsVocabularyValuesCreate(
    code: '',
    vocabulary: VisitsVocabularyValuesListVocabulary::PURPOSE(),
    active: true, // optional
    labels: [], // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```
