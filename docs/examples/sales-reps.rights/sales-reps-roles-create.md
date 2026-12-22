```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;
use Revenexx\Enums\SalesRoleCreateRequestScope;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesCreate(
    title: 'Field sales',
    active: true, // optional
    description: 'Looks after their own customers. Gives up to 10 % discount.', // optional
    descriptions: [
        'de' => 'Betreut die eigenen Kunden.',
        'en' => 'Looks after their own customers.'
    ], // optional
    key: 'field_sales', // optional
    labels: [
        'de' => 'Außendienst',
        'en' => 'Field sales'
    ], // optional
    limits: [
        'discount_percent' => 10
    ], // optional
    permissions: [], // optional
    position: 1, // optional
    scope: SalesRoleCreateRequestScope::OWN(), // optional
    idempotencyKey: '' // optional
);```
