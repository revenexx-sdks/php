```php
<?php

use Revenexx\Client;
use Revenexx\InputFile;
use Revenexx\Services\Apps;
use Revenexx\Enums\AppsCreateDeploymentReleaseMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$apps = new Apps($client);

$result = $apps->appsCreateDeployment(
    functionId: '',
    activate: true,
    code: InputFile::withPath('file.png'),
    commands: '', // optional
    entrypoint: '', // optional
    releaseMode: AppsCreateDeploymentReleaseMode::DEPLOY() // optional
);```
