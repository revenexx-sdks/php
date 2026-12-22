```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersOrganizations;
use Revenexx\Enums\OrganizationBlockRequestReason;
use Revenexx\Enums\OrganizationBlockRequestKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersOrganizations = new CustomersOrganizations($client);

$result = $customersOrganizations->customersOrganizationsBlock(
    id: '',
    reason: OrganizationBlockRequestReason::PAYMENTOVERDUE(),
    actor: '', // optional
    kind: OrganizationBlockRequestKind::ORDER(), // optional
    note: '', // optional
    idempotencyKey: '' // optional
);```
