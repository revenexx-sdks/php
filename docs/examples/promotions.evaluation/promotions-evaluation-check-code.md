```php
<?php

use Revenexx\Client;
use Revenexx\Services\PromotionsEvaluation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotionsEvaluation = new PromotionsEvaluation($client);

$result = $promotionsEvaluation->promotionsEvaluationCheckCode(
    code: '',
    contactId: '', // optional
    idempotencyKey: '' // optional
);```
