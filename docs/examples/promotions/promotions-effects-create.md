```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionEffectWriteKind;
use Revenexx\Enums\PromotionEffectWriteTargetScope;
use Revenexx\Enums\PromotionEffectWriteUnitChoice;
use Revenexx\Enums\PromotionEffectWriteValueType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEffectsCreate(
    promotionId: '',
    amount: 9.99, // optional
    appliesTo: null, // optional
    bundleId: '', // optional
    customPayload: null, // optional
    customShapeVersion: 1, // optional
    customTypeId: '', // optional
    freeItemQuantity: 1, // optional
    freeItems: null, // optional
    kind: PromotionEffectWriteKind::DISCOUNT(), // optional
    maxDiscount: 9.99, // optional
    message: null, // optional
    metadata: null, // optional
    position: 1, // optional
    requiresChoice: true, // optional
    spread: true, // optional
    targetScope: PromotionEffectWriteTargetScope::UNITPRICE(), // optional
    unitChoice: PromotionEffectWriteUnitChoice::CHEAPEST(), // optional
    unitPosition: 1, // optional
    valueType: PromotionEffectWriteValueType::PERCENTAGE(), // optional
    idempotencyKey: '' // optional
);```
