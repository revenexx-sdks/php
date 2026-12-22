# loyalty.programs

## loyalty-programs-list

List loyalty programmes

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;
use Revenexx\Enums\Trashed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    trashed: Trashed::EXCLUDE(), // optional
    id: '', // optional
    code: '', // optional
    description: '', // optional
    kind: '', // optional
    holder: '', // optional
    currency: '', // optional
    period: '', // optional
    autoEnroll: '', // optional
    active: '', // optional
    memberCount: '', // optional
    externalId: '', // optional
    deletedBy: '', // optional
    deletedById: '', // optional
    trashBatch: '', // optional
    purgeBlockedReason: '' // optional
);```

## loyalty-programs-create

Create a loyalty programme

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;
use Revenexx\Enums\LoyaltyProgramWriteKind;
use Revenexx\Enums\LoyaltyProgramWriteHolder;
use Revenexx\Enums\LoyaltyProgramWritePeriod;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsCreate(
    kind: LoyaltyProgramWriteKind::POINTS(),
    labels: null,
    active: true, // optional
    autoEnroll: true, // optional
    code: '', // optional
    currency: '', // optional
    description: '', // optional
    externalId: '', // optional
    externalRefs: null, // optional
    holder: LoyaltyProgramWriteHolder::CONTACT(), // optional
    metadata: null, // optional
    period: LoyaltyProgramWritePeriod::CALENDARYEAR(), // optional
    sourceData: null, // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## loyalty-programs-empty-trash

Empty the programme trash, deleting each one for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsEmptyTrash(
    idempotencyKey: '' // optional
);```

## loyalty-programs-purge

Delete the programmes that outlived the trash retention

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsPurge(
    idempotencyKey: '' // optional
);```

## loyalty-programs-delete

Move a programme to the trash, or delete it for good from there

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## loyalty-programs-get

Read one programme

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsGet(
    id: ''
);```

## loyalty-programs-update

Correct a programme

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;
use Revenexx\Enums\LoyaltyProgramPatchHolder;
use Revenexx\Enums\LoyaltyProgramPatchKind;
use Revenexx\Enums\LoyaltyProgramPatchPeriod;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsUpdate(
    id: '',
    active: true, // optional
    autoEnroll: true, // optional
    code: '', // optional
    currency: '', // optional
    description: '', // optional
    externalId: '', // optional
    externalRefs: null, // optional
    holder: LoyaltyProgramPatchHolder::CONTACT(), // optional
    kind: LoyaltyProgramPatchKind::POINTS(), // optional
    labels: null, // optional
    metadata: null, // optional
    period: LoyaltyProgramPatchPeriod::CALENDARYEAR(), // optional
    sourceData: null, // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## loyalty-programs-checklist

Check whether a programme is ready to start

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsChecklist(
    id: ''
);```

## loyalty-programs-figures

Read the active members of a programme per tier

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsFigures(
    id: ''
);```

## loyalty-programs-near-next-tier

List the holders just below their next tier

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;
use Revenexx\Enums\LoyaltyProgramsNearNextTierOrder;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsNearNextTier(
    id: '',
    period: '2026', // optional
    gap: 5000, // optional
    limit: 50, // optional
    offset: 0, // optional
    order: LoyaltyProgramsNearNextTierOrder::GAPASC() // optional
);```

## loyalty-programs-open-period

Open the yearly bonus agreements for every member of a turnover bonus programme

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsOpenPeriod(
    id: '',
    period: '', // optional
    idempotencyKey: '' // optional
);```

## loyalty-programs-preview

Preview who would hold which tier today, and what the programme would cost

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsPreview(
    id: '',
    period: '2026', // optional
    gap: 5000 // optional
);```

## loyalty-programs-restore

Bring a programme back out of the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## loyalty-programs-start

Start a programme

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsStart(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## loyalty-programs-summary

Read this app's part of the marketing start page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\LoyaltyPrograms;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$loyaltyPrograms = new LoyaltyPrograms($client);

$result = $loyaltyPrograms->loyaltyProgramsSummary(
    lang: Lang::DE(), // optional
    from: '2026-01-01', // optional
    to: '2026-01-01' // optional
);```
