```php
<?php

use Revenexx\Client;
use Revenexx\Services\ConsentManagerRegistry;
use Revenexx\Enums\PurposeCreateRequestLegalBasis;
use Revenexx\Enums\PurposeCreateRequestGoogleSignals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$consentManagerRegistry = new ConsentManagerRegistry($client);

$result = $consentManagerRegistry->consentManagerPurposesCreate(
    code: 'statistics',
    legalBasis: PurposeCreateRequestLegalBasis::CONSENT(),
    name: [
        'de' => 'Statistik',
        'en' => 'Statistics'
    ],
    createdAt: '', // optional
    googleSignals: [PurposeCreateRequestGoogleSignals::ANALYTICSSTORAGE()], // optional
    id: '', // optional
    isActive: true, // optional
    position: 1, // optional
    updatedAt: '', // optional
    idempotencyKey: '' // optional
);```
