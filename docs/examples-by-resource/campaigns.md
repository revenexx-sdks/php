# campaigns

## campaigns-list

List campaigns

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;
use Revenexx\Enums\Trashed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    trashed: Trashed::EXCLUDE(), // optional
    id: '', // optional
    code: '', // optional
    name: '', // optional
    description: '', // optional
    status: '', // optional
    effectiveState: '', // optional
    startMissed: '', // optional
    ownerId: '', // optional
    firstAudienceId: '', // optional
    utmCampaign: '', // optional
    goalMetric: '', // optional
    currency: '', // optional
    attributionModel: '', // optional
    compareCampaignId: '', // optional
    ordersCount: '', // optional
    externalId: '', // optional
    deletedBy: '', // optional
    deletedById: '', // optional
    trashBatch: '', // optional
    purgeBlockedReason: '', // optional
    audienceId: '' // optional
);```

## campaigns-create

Write a campaign down

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;
use Revenexx\Enums\CampaignWriteAttributionModel;
use Revenexx\Enums\CampaignWriteGoalMetric;
use Revenexx\Enums\CampaignWriteStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsCreate(
    name: '',
    attributionModel: CampaignWriteAttributionModel::FIRSTTOUCH(), // optional
    audienceIds: null, // optional
    code: '', // optional
    compareCampaignId: '', // optional
    currency: '', // optional
    description: '', // optional
    endsAt: '2026-01-01T12:00:00Z', // optional
    externalId: '', // optional
    externalRefs: null, // optional
    goalMetric: CampaignWriteGoalMetric::REVENUE(), // optional
    goalValue: 9.99, // optional
    metadata: null, // optional
    ownerId: '', // optional
    sourceData: null, // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    startsAt: '2026-01-01T12:00:00Z', // optional
    status: CampaignWriteStatus::DRAFT(), // optional
    tags: null, // optional
    utmCampaign: '', // optional
    idempotencyKey: '' // optional
);```

## campaigns-empty-trash

Empty the campaign trash, deleting each one for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsEmptyTrash(
    idempotencyKey: '' // optional
);```

## campaigns-purge

Delete the campaigns that outlived the trash retention

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsPurge(
    idempotencyKey: '' // optional
);```

## campaigns-delete

Move a campaign to the trash, or delete it for good from there

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## campaigns-get

Read one campaign

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsGet(
    id: ''
);```

## campaigns-update

Correct a campaign

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;
use Revenexx\Enums\CampaignPatchAttributionModel;
use Revenexx\Enums\CampaignPatchGoalMetric;
use Revenexx\Enums\CampaignPatchStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsUpdate(
    id: '',
    attributionModel: CampaignPatchAttributionModel::FIRSTTOUCH(), // optional
    audienceIds: null, // optional
    code: '', // optional
    compareCampaignId: '', // optional
    currency: '', // optional
    description: '', // optional
    endsAt: '2026-01-01T12:00:00Z', // optional
    externalId: '', // optional
    externalRefs: null, // optional
    goalMetric: CampaignPatchGoalMetric::REVENUE(), // optional
    goalValue: 9.99, // optional
    metadata: null, // optional
    name: '', // optional
    ownerId: '', // optional
    sourceData: null, // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    startsAt: '2026-01-01T12:00:00Z', // optional
    status: CampaignPatchStatus::DRAFT(), // optional
    tags: null, // optional
    utmCampaign: '', // optional
    idempotencyKey: '' // optional
);```

## campaigns-attach

Attach an asset to a campaign

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;
use Revenexx\Enums\CampaignAttachRequestAssetApp;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsAttach(
    id: '',
    adCampaignLinkId: '', // optional
    assetApp: CampaignAttachRequestAssetApp::PROMOTIONS(), // optional
    assetEntity: '', // optional
    assetId: '', // optional
    formId: '', // optional
    journeyId: '', // optional
    label: '', // optional
    libraryItemId: '', // optional
    mailingId: '', // optional
    pageId: '', // optional
    promotionId: '', // optional
    idempotencyKey: '' // optional
);```

## campaigns-collect

Take in the assets that name this campaign in their own app

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsCollect(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## campaigns-detach

Release an asset from a campaign

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;
use Revenexx\Enums\CampaignDetachRequestAssetApp;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsDetach(
    id: '',
    adCampaignLinkId: '', // optional
    assetApp: CampaignDetachRequestAssetApp::PROMOTIONS(), // optional
    assetEntity: '', // optional
    assetId: '', // optional
    formId: '', // optional
    journeyId: '', // optional
    label: '', // optional
    libraryItemId: '', // optional
    mailingId: '', // optional
    pageId: '', // optional
    promotionId: '', // optional
    idempotencyKey: '' // optional
);```

## campaigns-links

Build a URL tagged with the campaign UTM values

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsLinks(
    id: '',
    medium: '',
    url: '',
    content: '', // optional
    source: '', // optional
    term: '', // optional
    idempotencyKey: '' // optional
);```

## campaigns-performance

Read what a campaign achieved against its goal

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;
use Revenexx\Enums\CampaignsModel;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsPerformance(
    id: '',
    model: CampaignsModel::FIRSTTOUCH() // optional
);```

## campaigns-restore

Bring a campaign back out of the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## campaigns-results

Read the result of a campaign: one main figure, a comparison, revenue per euro of budget, the best channels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;
use Revenexx\Enums\CampaignsModel;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsResults(
    id: '',
    model: CampaignsModel::FIRSTTOUCH() // optional
);```

## campaigns-workspace

Read where a campaign stands: its five steps, what is open, its reach and its channels

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsWorkspace(
    id: ''
);```

## campaigns-summary

Read this app's part of the marketing start page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Campaigns;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaigns = new Campaigns($client);

$result = $campaigns->campaignsSummary(
    lang: Lang::DE(), // optional
    from: '2026-01-01', // optional
    to: '2026-01-01', // optional
    market: '' // optional
);```
