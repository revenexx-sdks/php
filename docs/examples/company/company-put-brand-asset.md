```php
<?php

use Revenexx\Client;
use Revenexx\Services\Company;
use Revenexx\Enums\CompanySlot;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$company = new Company($client);

$result = $company->companyPutBrandAsset(
    key: '',
    slot: CompanySlot::LOGOLIGHT(),
    data: '',
    ifMatch: ''
);```
