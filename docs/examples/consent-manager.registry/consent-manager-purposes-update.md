```php
<?php

use Revenexx\Client;
use Revenexx\Services\ConsentManagerRegistry;
use Revenexx\Enums\PurposeUpdateRequestGoogleSignals;
use Revenexx\Enums\PurposeUpdateRequestLegalBasis;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$consentManagerRegistry = new ConsentManagerRegistry($client);

$result = $consentManagerRegistry->consentManagerPurposesUpdate(
    id: '',
    code: 'statistics', // optional
    createdAt: '', // optional
    googleSignals: [PurposeUpdateRequestGoogleSignals::ANALYTICSSTORAGE()], // optional
    idBody: '', // optional
    isActive: true, // optional
    legalBasis: PurposeUpdateRequestLegalBasis::CONSENT(), // optional
    name: [
        'de' => 'Statistik',
        'en' => 'Statistics'
    ], // optional
    position: 1, // optional
    updatedAt: '', // optional
    idempotencyKey: '' // optional
);```
