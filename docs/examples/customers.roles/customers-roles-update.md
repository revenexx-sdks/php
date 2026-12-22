```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersRoles;
use Revenexx\Enums\RoleUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersRoles = new CustomersRoles($client);

$result = $customersRoles->customersRolesUpdate(
    key: 'einkauf-zentrale',
    active: true, // optional
    description: '', // optional
    descriptions: [], // optional
    isDefault: true, // optional
    labels: [], // optional
    position: 1, // optional
    title: 'Einkauf Zentrale', // optional
    tone: RoleUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```
