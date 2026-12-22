```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionConditionPatchKind;
use Revenexx\Enums\PromotionConditionPatchMatchMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditionsUpdate(
    id: '',
    addend: 9.99, // optional
    compareValue: null, // optional
    compareValueTo: null, // optional
    comparison: '', // optional
    factor: 9.99, // optional
    kind: PromotionConditionPatchKind::GROUP(), // optional
    matchMode: PromotionConditionPatchMatchMode::ALL(), // optional
    negate: true, // optional
    parentId: '', // optional
    position: 1, // optional
    promotionId: '', // optional
    rightSubject: '', // optional
    subject: '', // optional
    idempotencyKey: '' // optional
);```
