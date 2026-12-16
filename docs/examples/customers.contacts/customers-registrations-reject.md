```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersContacts;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersContacts = new CustomersContacts($client);

$result = $customersContacts->customersRegistrationsReject(
    contactId: '',
    reason: 'Could not be verified as a commercial buyer.',
    decidedBy: 'vertrieb@example.com', // optional
    idempotencyKey: '' // optional
);```
