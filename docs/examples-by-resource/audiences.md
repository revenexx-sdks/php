# audiences

## audiences-list

List audiences

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;
use Revenexx\Enums\Trashed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    trashed: Trashed::EXCLUDE(), // optional
    id: '', // optional
    code: '', // optional
    description: '', // optional
    kind: '', // optional
    ruleMatch: '', // optional
    active: '', // optional
    memberCount: '', // optional
    eligibleCount: '', // optional
    rulesSummary: '', // optional
    recomputeState: '', // optional
    recomputeError: '', // optional
    frozenFromId: '' // optional
);```

## audiences-create

Create an audience

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;
use Revenexx\Enums\AudienceWriteKind;
use Revenexx\Enums\AudienceWriteRuleMatch;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesCreate(
    active: true, // optional
    code: '', // optional
    description: '', // optional
    externalId: '', // optional
    externalRefs: null, // optional
    kind: AudienceWriteKind::ACTIVE(), // optional
    labels: null, // optional
    metadata: null, // optional
    ruleMatch: AudienceWriteRuleMatch::ALL(), // optional
    sourceData: null, // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## audiences-recompute-all

Recompute every active audience under one budget

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesRecomputeAll(
    idempotencyKey: '' // optional
);```

## audiences-empty-trash

Empty the audience trash, deleting each one for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesEmptyTrash(
    idempotencyKey: '' // optional
);```

## audiences-purge

Delete the audiences that outlived the trash retention

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesPurge(
    idempotencyKey: '' // optional
);```

## audiences-delete

Move a audience to the trash, or delete it for good from there

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## audiences-get

Read one audience

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesGet(
    id: ''
);```

## audiences-update

Correct an audience

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;
use Revenexx\Enums\AudiencePatchKind;
use Revenexx\Enums\AudiencePatchRuleMatch;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesUpdate(
    id: '',
    active: true, // optional
    code: '', // optional
    description: '', // optional
    externalId: '', // optional
    externalRefs: null, // optional
    kind: AudiencePatchKind::ACTIVE(), // optional
    labels: null, // optional
    metadata: null, // optional
    ruleMatch: AudiencePatchRuleMatch::ALL(), // optional
    sourceData: null, // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## audiences-freeze

Freeze an active audience into a new static one

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesFreeze(
    id: '',
    code: '', // optional
    description: '', // optional
    labels: [], // optional
    targetId: '', // optional
    idempotencyKey: '' // optional
);```

## audiences-preview

Count who would be in an audience, writing nothing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;
use Revenexx\Enums\AudiencePreviewRequestRuleMatch;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesPreview(
    id: '',
    ruleMatch: AudiencePreviewRequestRuleMatch::ALL(), // optional
    rules: [], // optional
    idempotencyKey: '' // optional
);```

## audiences-reach

Read whom an audience reaches by email, why nobody when nobody, and its rule as a sentence

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesReach(
    id: ''
);```

## audiences-recompute

Recompute an active audience — chunked, continues where it stopped

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesRecompute(
    id: '',
    restart: true, // optional
    idempotencyKey: '' // optional
);```

## audiences-restore

Bring a audience back out of the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## audiences-usage

Read the campaigns, mails and journeys that use an audience

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesUsage(
    id: ''
);```

## audiences-summary

Read this app's part of the marketing start page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesSummary(
    lang: Lang::DE(), // optional
    from: '2026-01-01', // optional
    to: '2026-01-01' // optional
);```

## audiences-vocabularies-list

List the closed lists this app enforces

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesVocabulariesList();
```

## audiences-vocabularies-get

Read one closed list with its values and labels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesVocabulariesGet(
    name: ''
);```
