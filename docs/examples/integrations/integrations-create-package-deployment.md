```php
<?php

use Revenexx\Client;
use Revenexx\InputFile;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsCreatePackageDeploymentReleaseMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreatePackageDeployment(
    packageId: '',
    code: InputFile::withPath('file.png'),
    activate: true, // optional
    releaseMode: IntegrationsCreatePackageDeploymentReleaseMode::DEPLOY() // optional
);```
