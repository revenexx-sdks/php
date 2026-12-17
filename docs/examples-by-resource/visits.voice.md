# visits.voice

## visits-voice-transcribe

Turn a dictated summary into a report draft

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsVoice;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsVoice = new VisitsVoice($client);

$result = $visitsVoice->visitsVoiceTranscribe(
    audio: '',
    mimeType: '',
    visitId: '',
    language: '', // optional
    idempotencyKey: '' // optional
);```
