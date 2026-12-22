```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;
use Revenexx\Enums\JourneyPatchTriggerKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysUpdate(
    id: '',
    campaignRef: '', // optional
    currency: '', // optional
    description: '', // optional
    goalConfig: null, // optional
    metadata: null, // optional
    name: '', // optional
    reenrol: true, // optional
    reenrolGapDays: 1, // optional
    triggerConfig: null, // optional
    triggerKind: JourneyPatchTriggerKind::EVENT(), // optional
    idempotencyKey: '' // optional
);```
