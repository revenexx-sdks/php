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

$result = $company->companyCreateLegalEntity(
    key: '',
    address: [],
    imprintContact: [],
    legalForm: '',
    legalName: '',
    tradingName: '',
    brandProfile: '', // optional
    contact: [], // optional
    description: '', // optional
    dpo: [], // optional
    economicId: '', // optional
    euRepresentative: '', // optional
    privacyAuthority: '', // optional
    privacyContactEmail: '', // optional
    professionalRules: '', // optional
    register: [], // optional
    representatives: [], // optional
    supervisoryAuthority: '', // optional
    taxNumber: '', // optional
    vatId: '' // optional
);```
