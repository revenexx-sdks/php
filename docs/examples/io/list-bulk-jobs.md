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
