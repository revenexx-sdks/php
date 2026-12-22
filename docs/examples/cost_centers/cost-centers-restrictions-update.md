```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;
use Revenexx\Enums\CostCenterRestrictionUpdateRequestType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersRestrictionsUpdate(
    id: '',
    active: true, // optional
    costCenterId: '', // optional
    parameters: [], // optional
    type: CostCenterRestrictionUpdateRequestType::CONTACT(), // optional
    idempotencyKey: '' // optional
);```
