```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;
use Revenexx\Enums\LoyaltyProgramWriteKind;
use Revenexx\Enums\LoyaltyProgramWriteHolder;
use Revenexx\Enums\LoyaltyProgramWritePeriod;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsCreate(
    kind: LoyaltyProgramWriteKind::POINTS(),
    labels: null,
    active: true, // optional
    autoEnroll: true, // optional
    code: '', // optional
    currency: '', // optional
    description: '', // optional
    externalId: '', // optional
    externalRefs: null, // optional
    holder: LoyaltyProgramWriteHolder::CONTACT(), // optional
    metadata: null, // optional
    period: LoyaltyProgramWritePeriod::CALENDARYEAR(), // optional
    sourceData: null, // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```
