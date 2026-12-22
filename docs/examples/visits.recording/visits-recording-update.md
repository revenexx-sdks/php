```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsRecording;
use Revenexx\Enums\RecordingPolicyUpdateCheckIn;
use Revenexx\Enums\RecordingPolicyUpdateOnSwitchOff;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsRecording = new VisitsRecording($client);

$result = $visitsRecording->visitsRecordingUpdate(
    id: '',
    changedBy: '', // optional
    checkIn: RecordingPolicyUpdateCheckIn::OFF(), // optional
    onSwitchOff: RecordingPolicyUpdateOnSwitchOff::KEEP(), // optional
    recordTimes: true, // optional
    retentionDays: 1, // optional
    storeCoordinates: true, // optional
    version: 1, // optional
    idempotencyKey: '' // optional
);```
