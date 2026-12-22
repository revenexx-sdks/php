```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;
use Revenexx\Enums\LoyaltyProgramPatchHolder;
use Revenexx\Enums\LoyaltyProgramPatchKind;
use Revenexx\Enums\LoyaltyProgramPatchPeriod;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsUpdate(
    id: '',
    active: true, // optional
    autoEnroll: true, // optional
    code: '', // optional
    currency: '', // optional
    description: '', // optional
    externalId: '', // optional
    externalRefs: null, // optional
    holder: LoyaltyProgramPatchHolder::CONTACT(), // optional
    kind: LoyaltyProgramPatchKind::POINTS(), // optional
    labels: null, // optional
    metadata: null, // optional
    period: LoyaltyProgramPatchPeriod::CALENDARYEAR(), // optional
    sourceData: null, // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```
