```php
<?php

use Revenexx\Client;
use Revenexx\Services\ConsentManagerRecords;
use Revenexx\Enums\ConsentRecordCreateRequestAction;
use Revenexx\Enums\ConsentRecordCreateRequestSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$consentManagerRecords = new ConsentManagerRecords($client);

$result = $consentManagerRecords->consentManagerRecordsCreate(
    action: ConsentRecordCreateRequestAction::ACCEPTALL(),
    consentId: '',
    locale: 'de',
    policyVersionId: '',
    surface: ConsentRecordCreateRequestSurface::FIRSTLAYER(),
    clientTs: '2026-01-01T12:00:00Z', // optional
    decisions: [], // optional
    pagePath: '/produkte/schrauben', // optional
    userAgentClass: 'Firefox 131', // optional
    idempotencyKey: '' // optional
);```
