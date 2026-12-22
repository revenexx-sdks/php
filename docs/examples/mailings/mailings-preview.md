```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;
use Revenexx\Enums\MailingPreviewRequestDevice;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsPreview(
    id: '',
    contactId: '', // optional
    device: MailingPreviewRequestDevice::DESKTOP(), // optional
    email: '', // optional
    firstName: '', // optional
    lastName: '', // optional
    locale: '', // optional
    market: '', // optional
    variantId: '', // optional
    idempotencyKey: '' // optional
);```
