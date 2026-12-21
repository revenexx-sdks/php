```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsTest(
    id: '',
    locale: '', // optional
    market: '', // optional
    recipients: [], // optional
    variantId: '', // optional
    idempotencyKey: '' // optional
);```
