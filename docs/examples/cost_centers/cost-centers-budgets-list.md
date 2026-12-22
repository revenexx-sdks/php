```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;
use Revenexx\Enums\CostCentersBudgetsListDiscarded;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetsList(
    limit: 1, // optional
    offset: 1, // optional
    order: '', // optional
    discarded: CostCentersBudgetsListDiscarded::INCLUDE() // optional
);```
