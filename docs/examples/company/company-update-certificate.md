```php
<?php

use Revenexx\Client;
use Revenexx\Services\Company;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$company = new Company($client);

$result = $company->companyUpdateCertificate(
    key: '',
    ifMatch: '',
    issuer: '', // optional
    kind: '', // optional
    legalEntity: '', // optional
    name: '', // optional
    number: '', // optional
    public: true, // optional
    url: '', // optional
    validUntil: '' // optional
);```
