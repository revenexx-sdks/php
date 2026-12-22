# journeys

## journeys-list

List journeys

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;
use Revenexx\Enums\Trashed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    trashed: Trashed::EXCLUDE(), // optional
    runningFrom: '2026-11-01', // optional
    runningTo: '2026-11-01', // optional
    createdFrom: '2026-11-01', // optional
    createdTo: '2026-11-01', // optional
    audienceId: '', // optional
    audienceCode: '', // optional
    id: '', // optional
    name: '', // optional
    description: '', // optional
    status: '', // optional
    triggerKind: '', // optional
    reenrol: '', // optional
    reenrolGapDays: '', // optional
    campaignRef: '', // optional
    templateCode: '', // optional
    currentVersion: '', // optional
    draftVersion: '', // optional
    triggerRanOn: '', // optional
    enrolledCount: '', // optional
    activeCount: '' // optional
);```

## journeys-create

Create a draft journey

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;
use Revenexx\Enums\JourneyWriteTriggerKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysCreate(
    name: '',
    campaignRef: '', // optional
    currency: '', // optional
    description: '', // optional
    entry: '', // optional
    goalConfig: null, // optional
    metadata: null, // optional
    reenrol: true, // optional
    reenrolGapDays: 1, // optional
    steps: [], // optional
    triggerConfig: null, // optional
    triggerKind: JourneyWriteTriggerKind::EVENT(), // optional
    idempotencyKey: '' // optional
);```

## journeys-empty-trash

Empty the journey trash, deleting each one for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysEmptyTrash(
    idempotencyKey: '' // optional
);```

## journeys-purge

Delete the journeys that outlived the trash retention

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysPurge(
    idempotencyKey: '' // optional
);```

## journeys-delete

Move a journey to the trash, or delete it for good from there

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## journeys-get

Read one journey

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysGet(
    id: ''
);```

## journeys-update

Correct a journey

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;
use Revenexx\Enums\JourneyPatchTriggerKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysUpdate(
    id: '',
    campaignRef: '', // optional
    currency: '', // optional
    description: '', // optional
    goalConfig: null, // optional
    metadata: null, // optional
    name: '', // optional
    reenrol: true, // optional
    reenrolGapDays: 1, // optional
    triggerConfig: null, // optional
    triggerKind: JourneyPatchTriggerKind::EVENT(), // optional
    idempotencyKey: '' // optional
);```

## journeys-archive

Archive a journey

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysArchive(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## journeys-enrol

Put one person into a live journey by hand

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysEnrol(
    id: '',
    contactId: '', // optional
    data: [], // optional
    email: '', // optional
    key: '', // optional
    market: '', // optional
    idempotencyKey: '' // optional
);```

## journeys-graph

Read the steps of a journey version

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysGraph(
    id: '',
    version: '' // optional
);```

## journeys-save-graph

Save the canvas as the draft

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysSaveGraph(
    id: '',
    steps: [],
    entry: '', // optional
    notes: '', // optional
    idempotencyKey: '' // optional
);```

## journeys-pause

Pause a live journey

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysPause(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## journeys-publish

Publish the draft

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysPublish(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## journeys-report

Read per-step counts of a journey

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysReport(
    id: '',
    version: '' // optional
);```

## journeys-restore

Bring a journey back out of the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## journeys-resume

Resume a paused journey

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysResume(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## journeys-run

Process the due steps of one journey now

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysRun(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## journeys-story

Read a journey as sentences with its gaps and Startklar list

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysStory(
    id: '',
    version: '' // optional
);```

## journeys-timeline

Read entries and reached goals of a journey per day

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysTimeline(
    id: ''
);```

## journeys-summary

Read this app's part of the marketing start page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Journeys;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$journeys = new Journeys($client);

$result = $journeys->journeysSummary(
    lang: Lang::DE(), // optional
    from: '2026-01-01', // optional
    to: '2026-01-01' // optional
);```
