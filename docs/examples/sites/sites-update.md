```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;
use Revenexx\Enums\SitesUpdateFramework;
use Revenexx\Enums\SitesUpdateAdapter;
use Revenexx\Enums\SitesUpdateBuildRuntime;
use Revenexx\Enums\SitesUpdateVcsTriggerMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesUpdate(
    siteId: '',
    framework: SitesUpdateFramework::ANALOG(),
    name: '',
    adapter: SitesUpdateAdapter::STATIC(), // optional
    buildCommand: 'npm run build', // optional
    buildRuntime: SitesUpdateBuildRuntime::NODE18_0(), // optional
    enabled: true, // optional
    fallbackFile: 'index.html', // optional
    installCommand: 'npm install', // optional
    installationId: '', // optional
    logging: true, // optional
    outputDirectory: '', // optional
    providerBranch: 'main', // optional
    providerRepositoryId: '', // optional
    providerRootDirectory: '', // optional
    providerSilentMode: true, // optional
    specification: 's-1vcpu-512mb', // optional
    timeout: 1, // optional
    vcsPreviewsEnabled: true, // optional
    vcsTriggerMode: SitesUpdateVcsTriggerMode::PUSH() // optional
);```
