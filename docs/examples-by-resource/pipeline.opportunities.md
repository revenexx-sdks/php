# pipeline.opportunities

## pipeline-opportunities-list

List opportunities in reach

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;
use Revenexx\Enums\PipelineOpportunitiesListOrder;
use Revenexx\Enums\PipelineOpportunitiesListStatus;
use Revenexx\Enums\PipelineOpportunitiesListQueue;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesList(
    limit: 1, // optional
    offset: 1, // optional
    order: PipelineOpportunitiesListOrder::EXPECTEDCLOSEONASC(), // optional
    pipelineId: '', // optional
    stageId: '', // optional
    status: PipelineOpportunitiesListStatus::OPEN(), // optional
    owner: '', // optional
    organizationId: '', // optional
    contactId: '', // optional
    queue: PipelineOpportunitiesListQueue::OPEN(), // optional
    closeFrom: '2026-01-01', // optional
    closeTo: '2026-01-01' // optional
);```

## pipeline-opportunities-create

Create an opportunity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesCreate(
    title: '',
    clientId: '', // optional
    contactId: '', // optional
    currency: '', // optional
    estimate: 9.99, // optional
    expectedCloseOn: '2026-01-01', // optional
    nextStep: '', // optional
    organizationId: '', // optional
    owner: '', // optional
    ownerName: '', // optional
    pipelineId: '', // optional
    source: '', // optional
    stageId: '', // optional
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-delete

Move an opportunity to the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-get

Read one opportunity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesGet(
    id: ''
);```

## pipeline-opportunities-update

Change an opportunity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesUpdate(
    id: '',
    baseVersion: 1, // optional
    contactId: '', // optional
    currency: '', // optional
    estimate: 9.99, // optional
    expectedCloseOn: '2026-01-01', // optional
    nextStep: '', // optional
    organizationId: '', // optional
    pipelineId: '', // optional
    source: '', // optional
    stageId: '', // optional
    title: '', // optional
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-assign

Give an opportunity to another owner

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesAssign(
    id: '',
    owner: '',
    baseVersion: 1, // optional
    ownerName: '', // optional
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-history

The stage history of an opportunity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesHistory(
    id: ''
);```

## pipeline-opportunities-interests

The products of interest of an opportunity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesInterests(
    id: ''
);```

## pipeline-opportunities-interests-save

Save the products of interest as a whole

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesInterestsSave(
    id: '',
    items: [],
    baseVersion: 1, // optional
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-lose

Lose an opportunity with a reason

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesLose(
    id: '',
    baseVersion: 1, // optional
    lostNote: '', // optional
    lostReason: '', // optional
    stageId: '', // optional
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-move

Move an opportunity to another open stage

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesMove(
    id: '',
    stageId: '',
    baseVersion: 1, // optional
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-quotes

The quotes linked to an opportunity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesQuotes(
    id: ''
);```

## pipeline-opportunities-quote-link

Link a quote to an opportunity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesQuoteLink(
    id: '',
    quoteId: '',
    baseVersion: 1, // optional
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-quote-unlink

Unlink a quote

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesQuoteUnlink(
    id: '',
    quoteId: '',
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-quote-primary

Make a linked quote primary

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesQuotePrimary(
    id: '',
    quoteId: '',
    baseVersion: 1, // optional
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-reopen

Reopen a won or lost opportunity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesReopen(
    id: '',
    baseVersion: 1, // optional
    stageId: '', // optional
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-restore

Restore an opportunity from the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## pipeline-opportunities-win

Win an opportunity

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineOpportunities;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineOpportunities = new PipelineOpportunities($client);

$result = $pipelineOpportunities->pipelineOpportunitiesWin(
    id: '',
    baseVersion: 1, // optional
    stageId: '', // optional
    idempotencyKey: '' // optional
);```
