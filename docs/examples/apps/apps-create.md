```php
<?php

use Revenexx\Client;
use Revenexx\Services\Apps;
use Revenexx\Enums\AppsCreateRuntime;
use Revenexx\Enums\AppsCreateScopes;
use Revenexx\Enums\AppsCreateVcsTriggerMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$apps = new Apps($client);

$result = $apps->appsCreate(
    functionId: '',
    name: '',
    runtime: AppsCreateRuntime::NODE18_0(),
    commands: 'npm install', // optional
    enabled: true, // optional
    entrypoint: 'src/main.js', // optional
    events: [], // optional
    execute: [
        'any'
    ], // optional
    installationId: '', // optional
    logging: true, // optional
    providerBranch: 'main', // optional
    providerRepositoryId: '', // optional
    providerRootDirectory: '', // optional
    providerSilentMode: true, // optional
    schedule: '0 3 * * *', // optional
    scopes: [AppsCreateScopes::SESSIONSWRITE()], // optional
    specification: 's-1vcpu-512mb', // optional
    timeout: 1, // optional
    vcsPreviewsEnabled: true, // optional
    vcsTriggerMode: AppsCreateVcsTriggerMode::PUSH() // optional
);```
