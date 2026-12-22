```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;
use Revenexx\Enums\JourneyWriteTriggerKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysCreate(
    name: '',
    campaignRef: '', // optional
    currency: '', // optional
    description: '', // optional
    entry: '', // optional
    goalConfig: null, // optional
    metadata: null, // optional
    reenrol: true, // optional
    reenrolGapDays: 1, // optional
    steps: [], // optional
    triggerConfig: null, // optional
    triggerKind: JourneyWriteTriggerKind::EVENT(), // optional
    idempotencyKey: '' // optional
);```
