```php
<?php

use Revenexx\Client;
use Revenexx\Services\Company;
use Revenexx\Enums\CompanyListRevisionsEntity;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$company = new Company($client);

$result = $company->companyListRevisions(
    entity: CompanyListRevisionsEntity::LEGALENTITY(), // optional
    key: '', // optional
    before: 1 // optional
);```
