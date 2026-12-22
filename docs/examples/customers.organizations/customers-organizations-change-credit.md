```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersOrganizations;
use Revenexx\Enums\OrganizationChangeCreditRequestReason;
use Revenexx\Enums\OrganizationChangeCreditRequestCreditLimitMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersOrganizations = new CustomersOrganizations($client);

$result = $customersOrganizations->customersOrganizationsChangeCredit(
    id: '',
    reason: OrganizationChangeCreditRequestReason::RATINGCHANGED(),
    creditLimit: 9.99, // optional
    creditLimitMode: OrganizationChangeCreditRequestCreditLimitMode::UNSET(), // optional
    note: '', // optional
    idempotencyKey: '' // optional
);```
