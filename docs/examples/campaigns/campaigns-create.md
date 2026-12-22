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
