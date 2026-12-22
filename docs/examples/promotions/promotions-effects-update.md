```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionEffectPatchKind;
use Revenexx\Enums\PromotionEffectPatchTargetScope;
use Revenexx\Enums\PromotionEffectPatchUnitChoice;
use Revenexx\Enums\PromotionEffectPatchValueType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEffectsUpdate(
    id: '',
    amount: 9.99, // optional
    appliesTo: null, // optional
    bundleId: '', // optional
    customPayload: null, // optional
    customShapeVersion: 1, // optional
    customTypeId: '', // optional
    freeItemQuantity: 1, // optional
    freeItems: null, // optional
    kind: PromotionEffectPatchKind::DISCOUNT(), // optional
    maxDiscount: 9.99, // optional
    message: null, // optional
    metadata: null, // optional
    position: 1, // optional
    promotionId: '', // optional
    requiresChoice: true, // optional
    spread: true, // optional
    targetScope: PromotionEffectPatchTargetScope::UNITPRICE(), // optional
    unitChoice: PromotionEffectPatchUnitChoice::CHEAPEST(), // optional
    unitPosition: 1, // optional
    valueType: PromotionEffectPatchValueType::PERCENTAGE(), // optional
    idempotencyKey: '' // optional
);```
