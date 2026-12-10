```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;
use Revenexx\Enums\SalesRepsRolesListScope;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesList(
    id: '', // optional
    key: 'field_sales', // optional
    title: 'Field sales', // optional
    description: 'Looks after their own customers. Gives up to 10 % discount.', // optional
    scope: SalesRepsRolesListScope::OWN(), // optional
    active: true, // optional
    isSystem: true, // optional
    position: 1, // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```
