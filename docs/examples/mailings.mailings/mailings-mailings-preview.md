```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsMailings;
use Revenexx\Enums\Device;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsMailings = new MailingsMailings($client);

$result = $mailingsMailings->mailingsMailingsPreview(
    id: '',
    contactId: '', // optional
    device: Device::DESKTOP(), // optional
    email: '', // optional
    firstName: '', // optional
    lastName: '', // optional
    locale: '', // optional
    market: '', // optional
    variantId: '', // optional
    idempotencyKey: '' // optional
);```
