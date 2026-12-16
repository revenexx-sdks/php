```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;
use Revenexx\Enums\SalesUserMembershipScope;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsPrincipalMembership(
    dimension: 'customers',
    repCode: 'VK-04711',
    scope: SalesUserMembershipScope::OWN(),
    idempotencyKey: '' // optional
);```
