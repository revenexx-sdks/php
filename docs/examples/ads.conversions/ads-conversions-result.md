```php
<?php

use Revenexx\Client;
use Revenexx\Services\AdsConversions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$adsConversions = new AdsConversions($client);

$result = $adsConversions->adsConversionsResult(
    id: '',
    error: '', // optional
    externalRef: '', // optional
    ok: true, // optional
    idempotencyKey: '' // optional
);```
