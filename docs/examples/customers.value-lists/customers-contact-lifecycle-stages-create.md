```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\ContactLifecycleStageCreateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactLifecycleStagesCreate(
    code: '',
    title: 'Lead',
    active: true, // optional
    description: 'Showed an interest of their own — a form, a fair, a call.', // optional
    descriptions: [
        'de' => 'Hat selbst Interesse gezeigt.',
        'en' => 'Showed an interest of their own.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Lead',
        'en' => 'Lead'
    ], // optional
    position: 1, // optional
    tone: ContactLifecycleStageCreateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```
