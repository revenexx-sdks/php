```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;
use Revenexx\Enums\AudiencePatchKind;
use Revenexx\Enums\AudiencePatchRuleMatch;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesUpdate(
    id: '',
    active: true, // optional
    code: '', // optional
    description: '', // optional
    externalId: '', // optional
    externalRefs: null, // optional
    kind: AudiencePatchKind::ACTIVE(), // optional
    labels: null, // optional
    metadata: null, // optional
    ruleMatch: AudiencePatchRuleMatch::ALL(), // optional
    sourceData: null, // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```
