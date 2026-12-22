# integrations

## integrations-list-credential-types

List credential types

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListCredentialTypes();
```

## integrations-get-credential-type

Show a credential type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetCredentialType(
    slug: ''
);```

## integrations-list-credentials

List credentials

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListCredentials(
    type: '' // optional
);```

## integrations-create-credential

Create a credential

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreateCredential(
    config: [],
    credentialTypeSlug: '',
    name: '',
    network: '' // optional
);```

## integrations-test-credential-draft

Test an unsaved credential

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsTestCredentialDraft(
    config: [],
    credentialTypeSlug: '',
    network: '' // optional
);```

## integrations-delete-credential

Delete a credential

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsDeleteCredential(
    id: ''
);```

## integrations-get-credential

Show a credential

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetCredential(
    id: ''
);```

## integrations-update-credential

Update a credential

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsUpdateCredential(
    id: '',
    config: [], // optional
    name: '', // optional
    network: '' // optional
);```

## integrations-test-credential

Test a saved credential

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsTestCredential(
    id: '',
    config: [] // optional
);```

## integrations-list-dead-letters

List the tenant's missed firings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsListDeadLettersStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListDeadLetters(
    status: [IntegrationsListDeadLettersStatus::PENDING()], // optional
    workflowId: 1, // optional
    since: '', // optional
    until: '', // optional
    page: 1, // optional
    perPage: 1, // optional
    search: '' // optional
);```

## integrations-get-dead-letters-summary

Count the tenant's missed firings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsGetDeadLettersSummaryStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetDeadLettersSummary(
    status: [IntegrationsGetDeadLettersSummaryStatus::PENDING()], // optional
    workflowId: 1, // optional
    since: '', // optional
    until: '', // optional
    page: 1, // optional
    perPage: 1, // optional
    search: '' // optional
);```

## integrations-discard-dead-letter

Discard a dead-lettered firing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsDiscardDeadLetter(
    id: ''
);```

## integrations-replay-dead-letter

Replay a dead-lettered firing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsReplayDeadLetter(
    id: ''
);```

## integrations-list-nodes

List nodes

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsListNodesFields;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListNodes(
    namespace: '', // optional
    fields: '', // optional
    fieldsBody: IntegrationsListNodesFields::SUMMARY() // optional
);```

## integrations-list-node-versions

List versions for a node

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListNodeVersions(
    slug: ''
);```

## integrations-get-node

Show a node

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetNode(
    slug: '',
    version: ''
);```

## integrations-get-node-usage

Show how widely a node version is used

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetNodeUsage(
    slug: '',
    version: ''
);```

## integrations-list-packages

List integrations

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListPackages(
    queries: [], // optional
    search: '', // optional
    total: true // optional
);```

## integrations-create-package

Create integration

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsCreatePackageVcsTriggerMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreatePackage(
    integrationId: '',
    name: '',
    enabled: true, // optional
    installationId: '', // optional
    logging: true, // optional
    providerBranch: '', // optional
    providerRepositoryId: '', // optional
    providerRootDirectory: '', // optional
    providerSilentMode: true, // optional
    vcsPreviewsEnabled: true, // optional
    vcsTriggerMode: IntegrationsCreatePackageVcsTriggerMode::PUSH() // optional
);```

## integrations-delete-package

Delete integration

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsDeletePackage(
    packageId: ''
);```

## integrations-get-package

Get integration

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetPackage(
    packageId: ''
);```

## integrations-update-package

Update integration

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsUpdatePackageVcsTriggerMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsUpdatePackage(
    packageId: '',
    name: '',
    enabled: true, // optional
    installationId: '', // optional
    logging: true, // optional
    providerBranch: '', // optional
    providerRepositoryId: '', // optional
    providerRootDirectory: '', // optional
    providerSilentMode: true, // optional
    vcsPreviewsEnabled: true, // optional
    vcsTriggerMode: IntegrationsUpdatePackageVcsTriggerMode::PUSH() // optional
);```

## integrations-list-package-deployments

List deployments

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListPackageDeployments(
    packageId: '',
    queries: [], // optional
    search: '', // optional
    total: true // optional
);```

## integrations-create-package-deployment

Create deployment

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

## integrations-create-package-vcs-deployment

Create VCS deployment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsCreatePackageVcsDeploymentType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreatePackageVcsDeployment(
    packageId: '',
    reference: '',
    type: IntegrationsCreatePackageVcsDeploymentType::BRANCH(),
    activate: true // optional
);```

## integrations-get-package-deployment

Get deployment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetPackageDeployment(
    packageId: '',
    deploymentId: ''
);```

## integrations-list-package-releases

List integration releases

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListPackageReleases(
    packageId: ''
);```

## integrations-accept-package-release

Accept integration release candidate

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsAcceptPackageRelease(
    packageId: '',
    rc: 1, // optional
    version: '' // optional
);```

## integrations-rebuild-package-release

Rebuild integration release

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsRebuildPackageRelease(
    packageId: '',
    version: '',
    commit: '' // optional
);```

## integrations-list-tenant-runs

List the tenant's runs

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsStatus;
use Revenexx\Enums\IntegrationsTriggerType;
use Revenexx\Enums\IntegrationsSort;
use Revenexx\Enums\IntegrationsDirection;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListTenantRuns(
    status: [IntegrationsStatus::PENDING()], // optional
    workflowId: 1, // optional
    since: '', // optional
    until: '', // optional
    page: 1, // optional
    perPage: 1, // optional
    triggerType: IntegrationsTriggerType::MANUAL(), // optional
    search: '', // optional
    sort: IntegrationsSort::CREATEDAT(), // optional
    direction: IntegrationsDirection::ASC() // optional
);```

## integrations-list-latest-runs

The latest run of each workflow

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListLatestRuns();
```

## integrations-get-runs-summary

Count the tenant's runs

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsStatus;
use Revenexx\Enums\IntegrationsTriggerType;
use Revenexx\Enums\IntegrationsSort;
use Revenexx\Enums\IntegrationsDirection;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetRunsSummary(
    status: [IntegrationsStatus::PENDING()], // optional
    workflowId: 1, // optional
    since: '', // optional
    until: '', // optional
    page: 1, // optional
    perPage: 1, // optional
    triggerType: IntegrationsTriggerType::MANUAL(), // optional
    search: '', // optional
    sort: IntegrationsSort::CREATEDAT(), // optional
    direction: IntegrationsDirection::ASC() // optional
);```

## integrations-list-schedules

List the tenant's schedules

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListSchedules(
    active: true, // optional
    timezone: '', // optional
    nextFireCount: 1 // optional
);```

## integrations-list-secrets

List secrets

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListSecrets();
```

## integrations-create-secret

Create or update a secret

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreateSecret(
    key: '',
    value: ''
);```

## integrations-delete-secret

Delete a secret

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsDeleteSecret(
    key: ''
);```

## integrations-update-secret

Update a secret value

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsUpdateSecret(
    key: '',
    value: ''
);```

## integrations-list-templates

List templates

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsListTemplatesInclude;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListTemplates(
    include: '', // optional
    slugs: '', // optional
    includeBody: IntegrationsListTemplatesInclude::DEFINITION(), // optional
    slugsBody: '' // optional
);```

## integrations-get-template

Show a template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetTemplate(
    slug: ''
);```

## integrations-instantiate-template

Instantiate a template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsInstantiateTemplate(
    slug: '',
    credentialBindings: [], // optional
    name: '' // optional
);```

## integrations-get-template-requirements

Template installation requirements

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetTemplateRequirements(
    slug: ''
);```

## integrations-list-workflows

List workflows

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListWorkflows();
```

## integrations-create-workflow

Create a workflow

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsCreateWorkflowBlobDefinitionVersion;
use Revenexx\Enums\IntegrationsCreateWorkflowExecutionMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreateWorkflow(
    blobDefinitionVersion: IntegrationsCreateWorkflowBlobDefinitionVersion::V0DRAFT(),
    name: '',
    active: true, // optional
    blob: [], // optional
    description: '', // optional
    executionMode: IntegrationsCreateWorkflowExecutionMode::ASYNCONLY(), // optional
    triggers: [] // optional
);```

## integrations-delete-workflow

Delete a workflow

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsDeleteWorkflow(
    id: ''
);```

## integrations-get-workflow

Show a workflow

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetWorkflow(
    id: ''
);```

## integrations-update-workflow

Replace a workflow

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsUpdateWorkflowBlobDefinitionVersion;
use Revenexx\Enums\IntegrationsUpdateWorkflowExecutionMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsUpdateWorkflow(
    id: '',
    active: true,
    blobDefinitionVersion: IntegrationsUpdateWorkflowBlobDefinitionVersion::V0DRAFT(),
    executionMode: IntegrationsUpdateWorkflowExecutionMode::ASYNCONLY(),
    name: '',
    blob: [], // optional
    description: '', // optional
    triggers: [] // optional
);```

## integrations-list-workflow-dead-letters

List dead-lettered firings for a workflow

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListWorkflowDeadLetters(
    workflowId: '',
    page: 1, // optional
    perPage: 1 // optional
);```

## integrations-list-runs

List runs for a workflow

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsStatus;
use Revenexx\Enums\IntegrationsTriggerType;
use Revenexx\Enums\IntegrationsSort;
use Revenexx\Enums\IntegrationsDirection;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListRuns(
    workflowId: '',
    page: 1, // optional
    perPage: 1, // optional
    status: [IntegrationsStatus::PENDING()], // optional
    triggerType: IntegrationsTriggerType::MANUAL(), // optional
    sort: IntegrationsSort::CREATEDAT(), // optional
    direction: IntegrationsDirection::ASC(), // optional
    workflowIdQuery: '', // optional
    since: '', // optional
    until: '', // optional
    search: '' // optional
);```

## integrations-create-run

Start a workflow run

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreateRun(
    workflowId: '',
    mode: '', // optional
    triggerHandle: '', // optional
    triggerPayload: [] // optional
);```

## integrations-get-run

Get a workflow run

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetRun(
    workflowId: '',
    runId: ''
);```

## integrations-cancel-run

Cancel a running workflow run

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCancelRun(
    workflowId: '',
    runId: '',
    reason: '' // optional
);```

## integrations-get-run-details

Get execution details for a workflow run

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetRunDetails(
    workflowId: '',
    runId: ''
);```

## integrations-get-run-history

Get execution history for a workflow run

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetRunHistory(
    workflowId: '',
    runId: '',
    pageToken: '', // optional
    pageSize: 1 // optional
);```

## integrations-resume-run

Resume a failed workflow run from its failed step

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsResumeRun(
    workflowId: '',
    runId: '',
    reason: '' // optional
);```

## integrations-retry-run

Re-run a previous workflow run

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsRetryRun(
    workflowId: '',
    runId: ''
);```

## integrations-get-run-stack-trace

Get the current call stack of a running workflow

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsGetRunStackTrace(
    workflowId: '',
    runId: ''
);```

## integrations-list-run-steps

Get the per-node steps of a workflow run

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsListRunStepsIncludePayloads;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListRunSteps(
    workflowId: '',
    runId: '',
    includePayloads: IntegrationsListRunStepsIncludePayloads::TRUE() // optional
);```

## integrations-terminate-run

Terminate a running workflow run

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsTerminateRun(
    workflowId: '',
    runId: '',
    reason: '' // optional
);```

## integrations-list-triggers

List triggers for a workflow

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListTriggers(
    workflowId: '',
    nextFireCount: 1 // optional
);```

## integrations-create-trigger

Create a trigger

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsCreateTriggerType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsCreateTrigger(
    workflowId: '',
    handle: '',
    type: IntegrationsCreateTriggerType::MANUAL(),
    active: true, // optional
    config: [], // optional
    name: '' // optional
);```

## integrations-rotate-trigger-secret

Rotate the ingest secret of a public webhook trigger

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsRotateTriggerSecret(
    workflowId: '',
    triggerHandle: ''
);```

## integrations-delete-trigger

Delete a trigger

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsDeleteTrigger(
    workflowId: '',
    triggerId: ''
);```

## integrations-update-trigger

Update a trigger

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsUpdateTriggerType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsUpdateTrigger(
    workflowId: '',
    triggerId: '',
    active: true,
    type: IntegrationsUpdateTriggerType::MANUAL(),
    config: [], // optional
    name: '' // optional
);```
