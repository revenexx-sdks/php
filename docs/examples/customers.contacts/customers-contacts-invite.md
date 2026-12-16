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

$result = $customersContacts->customersContactsInvite(
    contactId: '',
    invitedBy: '', // optional
    url: 'https://shop.example.com/anmelden', // optional
    idempotencyKey: '' // optional
);```
