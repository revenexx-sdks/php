```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\ConditionValidateRequestKind;
use Revenexx\Enums\ConditionValidateRequestMatchMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditionsValidate(
    compareValue: null, // optional
    compareValueTo: null, // optional
    comparison: '', // optional
    depth: 1, // optional
    kind: ConditionValidateRequestKind::GROUP(), // optional
    matchMode: ConditionValidateRequestMatchMode::ALL(), // optional
    rightSubject: '', // optional
    subject: '', // optional
    idempotencyKey: '' // optional
);```
