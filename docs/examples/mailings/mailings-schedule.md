```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;
use Revenexx\Enums\MailingScheduleRequestTimezoneMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsSchedule(
    id: '',
    sendAt: '', // optional
    start: true, // optional
    timezoneMode: MailingScheduleRequestTimezoneMode::TENANT(), // optional
    idempotencyKey: '' // optional
);```
