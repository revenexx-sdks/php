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
