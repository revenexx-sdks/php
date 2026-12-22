```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\LegalFormUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLegalFormsUpdate(
    id: '',
    active: true, // optional
    description: 'Gesellschaft mit beschränkter Haftung.', // optional
    descriptions: [
        'de' => 'Gesellschaft mit beschränkter Haftung.',
        'en' => 'Private limited company.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'GmbH',
        'en' => 'GmbH'
    ], // optional
    position: 1, // optional
    title: 'GmbH', // optional
    tone: LegalFormUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```
