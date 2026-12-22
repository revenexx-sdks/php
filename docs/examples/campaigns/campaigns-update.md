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
