# sites

## sites-list

List sites

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesList(
    queries: [], // optional
    search: '', // optional
    total: true // optional
);```

## sites-create

Create site

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;
use Revenexx\Enums\SitesCreateBuildRuntime;
use Revenexx\Enums\SitesCreateFramework;
use Revenexx\Enums\SitesCreateAdapter;
use Revenexx\Enums\SitesCreateVcsTriggerMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesCreate(
    buildRuntime: SitesCreateBuildRuntime::NODE18_0(),
    framework: SitesCreateFramework::ANALOG(),
    name: '',
    siteId: '',
    adapter: SitesCreateAdapter::STATIC(), // optional
    buildCommand: 'npm run build', // optional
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
    vcsTriggerMode: SitesCreateVcsTriggerMode::PUSH() // optional
);```

## sites-list-frameworks

List frameworks

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesListFrameworks();
```

## sites-list-specifications

List specifications

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesListSpecifications();
```

## sites-delete

Delete site

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesDelete(
    siteId: ''
);```

## sites-get

Get site

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesGet(
    siteId: ''
);```

## sites-update

Update site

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

## sites-update-site-deployment

Update site's deployment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesUpdateSiteDeployment(
    siteId: '',
    deploymentId: ''
);```

## sites-list-deployments

List deployments

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesListDeployments(
    siteId: '',
    queries: [], // optional
    search: '', // optional
    total: true // optional
);```

## sites-create-deployment

Create deployment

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

## sites-create-duplicate-deployment

Create duplicate deployment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesCreateDuplicateDeployment(
    siteId: '',
    deploymentId: ''
);```

## sites-create-template-deployment

Create template deployment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;
use Revenexx\Enums\SitesCreateTemplateDeploymentType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesCreateTemplateDeployment(
    siteId: '',
    owner: '',
    reference: '',
    repository: '',
    rootDirectory: '',
    type: SitesCreateTemplateDeploymentType::BRANCH(),
    activate: true // optional
);```

## sites-create-vcs-deployment

Create VCS deployment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;
use Revenexx\Enums\SitesCreateVcsDeploymentType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesCreateVcsDeployment(
    siteId: '',
    reference: 'main',
    type: SitesCreateVcsDeploymentType::BRANCH(),
    activate: true // optional
);```

## sites-delete-deployment

Delete deployment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesDeleteDeployment(
    siteId: '',
    deploymentId: ''
);```

## sites-get-deployment

Get deployment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesGetDeployment(
    siteId: '',
    deploymentId: ''
);```

## sites-get-deployment-download

Get deployment download

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;
use Revenexx\Enums\SitesGetDeploymentDownloadType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesGetDeploymentDownload(
    siteId: '',
    deploymentId: '',
    type: SitesGetDeploymentDownloadType::SOURCE() // optional
);```

## sites-update-deployment-status

Update deployment status

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesUpdateDeploymentStatus(
    siteId: '',
    deploymentId: ''
);```

## sites-list-logs

List logs

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesListLogs(
    siteId: '',
    queries: [], // optional
    total: true // optional
);```

## sites-delete-log

Delete log

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesDeleteLog(
    siteId: '',
    logId: ''
);```

## sites-get-log

Get log

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesGetLog(
    siteId: '',
    logId: ''
);```

## sites-list-variables

List variables

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesListVariables(
    siteId: ''
);```

## sites-create-variable

Create variable

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesCreateVariable(
    siteId: '',
    key: '',
    value: '',
    secret: true // optional
);```

## sites-delete-variable

Delete variable

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesDeleteVariable(
    siteId: '',
    variableId: ''
);```

## sites-get-variable

Get variable

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesGetVariable(
    siteId: '',
    variableId: ''
);```

## sites-update-variable

Update variable

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Sites;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$sites = new Sites($client);

$result = $sites->sitesUpdateVariable(
    siteId: '',
    variableId: '',
    key: '',
    secret: true, // optional
    value: '' // optional
);```
