```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionWriteConditionMatch;
use Revenexx\Enums\PromotionWriteReach;
use Revenexx\Enums\PromotionWriteRecurrenceKind;
use Revenexx\Enums\PromotionWriteReturnBehaviour;
use Revenexx\Enums\PromotionWriteStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsCreate(
    name: '',
    audienceChannels: null, // optional
    audienceRoles: null, // optional
    audienceSegments: null, // optional
    budgetDiscount: 9.99, // optional
    budgetRedemptions: 1, // optional
    campaignRef: '', // optional
    channelId: '', // optional
    code: '', // optional
    conditionMatch: PromotionWriteConditionMatch::ALL(), // optional
    currency: '', // optional
    deletedAt: '2026-01-01T12:00:00Z', // optional
    deletedBy: '', // optional
    deletedById: '', // optional
    description: '', // optional
    endsAt: '2026-01-01T12:00:00Z', // optional
    exclusive: true, // optional
    groupId: '', // optional
    labelId: '', // optional
    labels: null, // optional
    limitPerContact: 1, // optional
    limitPerOrganization: 1, // optional
    metadata: null, // optional
    priority: 1, // optional
    productIds: null, // optional
    productSkus: null, // optional
    productSync: null, // optional
    purgeAt: '2026-01-01T12:00:00Z', // optional
    purgeBlockedReason: '', // optional
    reach: PromotionWriteReach::AUTOMATIC(), // optional
    recurrenceDays: null, // optional
    recurrenceFrom: '', // optional
    recurrenceKind: PromotionWriteRecurrenceKind::NONE(), // optional
    recurrenceUntil: '', // optional
    recurrenceWeekdays: null, // optional
    returnBehaviour: PromotionWriteReturnBehaviour::REVERSEPROPORTIONALLY(), // optional
    searchBestCombination: true, // optional
    startsAt: '2026-01-01T12:00:00Z', // optional
    status: PromotionWriteStatus::DRAFT(), // optional
    tags: null, // optional
    template: '', // optional
    timezone: '', // optional
    trashBatch: '', // optional
    whileInStock: true, // optional
    idempotencyKey: '' // optional
);```
