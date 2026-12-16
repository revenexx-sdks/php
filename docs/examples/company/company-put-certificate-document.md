```php
<?php

use Revenexx\Client;
use Revenexx\InputFile;
use Revenexx\Services\Company;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$company = new Company($client);

$result = $company->companyPutCertificateDocument(
    key: '',
    data: InputFile::withPath('file.png'),
    ifMatch: ''
);```
