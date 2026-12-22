```php
<?php

use Revenexx\Client;
use Revenexx\Services\Storage;
use Revenexx\Enums\CreateUploadRequestVisibility;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$storage = new Storage($client);

$result = $storage->uploadStore(
    fileName: '',
    sizeBytes: 1,
    altText: '', // optional
    description: '', // optional
    displayName: '', // optional
    folderId: '', // optional
    tags: [], // optional
    visibility: CreateUploadRequestVisibility::PUBLIC() // optional
);```
