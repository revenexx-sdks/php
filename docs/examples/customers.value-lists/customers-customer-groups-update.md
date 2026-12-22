```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\CustomerGroupUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersCustomerGroupsUpdate(
    id: '',
    active: true, // optional
    description: 'Installs electrical systems for third parties.', // optional
    descriptions: [
        'de' => 'Errichtet elektrische Anlagen für Dritte.',
        'en' => 'Installs electrical systems for third parties.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Elektroinstallationsbetrieb',
        'en' => 'Electrical installer'
    ], // optional
    position: 1, // optional
    title: 'Electrical installer', // optional
    tone: CustomerGroupUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```
