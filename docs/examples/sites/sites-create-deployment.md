```php
<?php

use Revenexx\Client;
use Revenexx\InputFile;
use Revenexx\Services\Sites;
use Revenexx\Enums\SitesCreateDeploymentReleaseMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesCreateDeployment(
    siteId: '',
    activate: true,
    code: InputFile::withPath('file.png'),
    buildCommand: '', // optional
    installCommand: '', // optional
    outputDirectory: '', // optional
    releaseMode: SitesCreateDeploymentReleaseMode::DEPLOY() // optional
);```
