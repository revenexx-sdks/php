# io

## list-bulk-jobs

List bulk jobs for the tenant

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;
use Revenexx\Enums\ListBulkJobsType;
use Revenexx\Enums\ListBulkJobsStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->listBulkJobs(
    type: ListBulkJobsType::IMPORT(), // optional
    status: ListBulkJobsStatus::PENDING(), // optional
    vendor: '', // optional
    app: '', // optional
    entity: '', // optional
    limit: 1 // optional
);```

## get-bulk-job

Get a bulk job's status

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->getBulkJob(
    id: ''
);```

## list-io-entities

Catalogue of importable / exportable entities

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->listIoEntities();
```

## create-export

Export a tenant's entity to object storage

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;
use Revenexx\Enums\CreateExportFormat;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->createExport(
    app: '',
    entity: '',
    vendor: '',
    format: CreateExportFormat::CSV(), // optional
    profileId: '' // optional
);```

## get-export-url

Signed download URL for a finished export

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->getExportUrl(
    id: ''
);```

## create-import

Register an uploaded object as an import job

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;
use Revenexx\Enums\CreateImportFormat;
use Revenexx\Enums\CreateImportMode;
use Revenexx\Enums\CreateImportTarget;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->createImport(
    app: '',
    entity: '',
    objectKey: '',
    vendor: '',
    dryRun: true, // optional
    format: CreateImportFormat::CSV(), // optional
    keys: [], // optional
    maxRejects: 1, // optional
    mode: CreateImportMode::UPSERT(), // optional
    profileId: '', // optional
    target: CreateImportTarget::LIVE() // optional
);```

## delete-import-source

Remove the uploaded file of an import

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->deleteImportSource(
    id: ''
);```

## list-profiles

List the tenant's import/export profiles

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->listProfiles();
```

## create-profile

Create an import/export profile

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;
use Revenexx\Enums\CreateProfileDirection;
use Revenexx\Enums\CreateProfileFormat;
use Revenexx\Enums\CreateProfileApplyMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->createProfile(
    app: '',
    direction: CreateProfileDirection::IMPORT(),
    entity: '',
    format: CreateProfileFormat::CSV(),
    name: '',
    vendor: '',
    applyMode: CreateProfileApplyMode::UPSERT(), // optional
    mapping: [], // optional
    markets: [], // optional
    options: [] // optional
);```

## delete-profile

Delete an import/export profile

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->deleteProfile(
    id: ''
);```

## show-profile

Get one import/export profile

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->showProfile(
    id: ''
);```

## update-profile

Update an import/export profile

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;
use Revenexx\Enums\UpdateProfileDirection;
use Revenexx\Enums\UpdateProfileFormat;
use Revenexx\Enums\UpdateProfileApplyMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->updateProfile(
    id: '',
    app: '',
    direction: UpdateProfileDirection::IMPORT(),
    entity: '',
    format: UpdateProfileFormat::CSV(),
    name: '',
    vendor: '',
    applyMode: UpdateProfileApplyMode::UPSERT(), // optional
    mapping: [], // optional
    markets: [], // optional
    options: [] // optional
);```

## run-profile

Run a saved profile (on-click import/export)

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->runProfile(
    id: '',
    dryRun: true, // optional
    markets: [], // optional
    objectKey: '' // optional
);```

## create-upload

Mint a tenant-scoped signed upload URL

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Io;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$io = new Io($client);

$result = $io->createUpload(
    extension: 'csv' // optional
);```
