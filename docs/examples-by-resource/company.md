# company

## company-get-brand

Only the brand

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

$result = $company->companyGetBrand(
    domain: '', // optional
    brandProfile: '' // optional
);```

## company-list-brand-profiles

The looks the tenant's surfaces choose from, the default first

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

$result = $company->companyListBrandProfiles();
```

## company-create-brand-profile

Add a brand profile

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

$result = $company->companyCreateBrandProfile(
    key: '',
    name: '',
    primaryColor: '',
    accentColor: '' // optional
);```

## company-delete-brand-profile

Remove a brand profile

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

$result = $company->companyDeleteBrandProfile(
    key: '',
    ifMatch: ''
);```

## company-get-brand-profile

One brand profile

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

$result = $company->companyGetBrandProfile(
    key: ''
);```

## company-update-brand-profile

Change the name or a colour. Only the fields given change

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

$result = $company->companyUpdateBrandProfile(
    key: '',
    ifMatch: '',
    accentColor: '', // optional
    name: '', // optional
    primaryColor: '' // optional
);```

## company-delete-brand-asset

Take a picture out of the profile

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

$result = $company->companyDeleteBrandAsset(
    key: '',
    slot: CompanySlot::LOGOLIGHT(),
    ifMatch: ''
);```

## company-put-brand-asset

Upload a logo, a symbol or a favicon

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

## company-set-default-brand-profile

Make it the default, shown wherever nobody names another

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

$result = $company->companySetDefaultBrandProfile(
    key: ''
);```

## company-restore-brand-profile

Go back to an earlier version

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

$result = $company->companyRestoreBrandProfile(
    key: '',
    revision: 1,
    ifMatch: ''
);```

## company-list-brand-profile-usages

What builds on it, and so keeps it from being removed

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

$result = $company->companyListBrandProfileUsages(
    key: ''
);```

## company-list-certificates

The certificates and standards the companies hold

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

$result = $company->companyListCertificates(
    legalEntity: '' // optional
);```

## company-create-certificate

Add a certificate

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

$result = $company->companyCreateCertificate(
    issuer: '', // optional
    kind: '', // optional
    legalEntity: '', // optional
    name: '', // optional
    number: '', // optional
    public: true, // optional
    url: '', // optional
    validUntil: '' // optional
);```

## company-delete-certificate

Remove a certificate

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

$result = $company->companyDeleteCertificate(
    key: '',
    ifMatch: ''
);```

## company-get-certificate

One certificate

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

$result = $company->companyGetCertificate(
    key: ''
);```

## company-update-certificate

Change a certificate. Only the fields given change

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

## company-delete-certificate-document

Take the PDF away from a certificate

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

$result = $company->companyDeleteCertificateDocument(
    key: '',
    ifMatch: ''
);```

## company-get-certificate-document

The PDF kept with a certificate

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

$result = $company->companyGetCertificateDocument(
    key: ''
);```

## company-put-certificate-document

Keep a PDF with a certificate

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

## company-list-entities

Keys and names for a field in which somebody chooses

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

$result = $company->companyListEntities();
```

## company-list-legal-entities

The companies the tenant sells as, the default first, 25 a page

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

$result = $company->companyListLegalEntities(
    q: '', // optional
    page: 1 // optional
);```

## company-create-legal-entity

Add a legal entity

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

## company-delete-legal-entity

Remove a legal entity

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

$result = $company->companyDeleteLegalEntity(
    key: '',
    ifMatch: ''
);```

## company-get-legal-entity

One legal entity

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

$result = $company->companyGetLegalEntity(
    key: ''
);```

## company-update-legal-entity

Change a legal entity. Only the fields given change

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

$result = $company->companyUpdateLegalEntity(
    key: '',
    ifMatch: '',
    address: [], // optional
    brandProfile: '', // optional
    contact: [], // optional
    description: '', // optional
    dpo: [], // optional
    economicId: '', // optional
    euRepresentative: '', // optional
    imprintContact: [], // optional
    legalForm: '', // optional
    legalName: '', // optional
    privacyAuthority: '', // optional
    privacyContactEmail: '', // optional
    professionalRules: '', // optional
    register: [], // optional
    representatives: [], // optional
    supervisoryAuthority: '', // optional
    taxNumber: '', // optional
    tradingName: '', // optional
    vatId: '' // optional
);```

## company-set-default-legal-entity

Make it the default, the seller wherever a domain or a market names none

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

$result = $company->companySetDefaultLegalEntity(
    key: ''
);```

## company-list-legal-entity-usages

What builds on it, and so keeps it from being removed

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

$result = $company->companyListLegalEntityUsages(
    key: ''
);```

## company-get-profile

Social profiles and a short description of the tenant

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

$result = $company->companyGetProfile();
```

## company-update-profile

Change the profile. Only the fields given change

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

$result = $company->companyUpdateProfile(
    ifMatch: '',
    description: '', // optional
    sameAs: [] // optional
);```

## company-get-public

Everything a domain may show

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

$result = $company->companyGetPublic(
    domain: '',
    brandProfile: '' // optional
);```

## company-list-revisions

Who changed what, newest first, 50 a page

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
