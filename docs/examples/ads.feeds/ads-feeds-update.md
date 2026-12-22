```php
<?php

use Revenexx\Client;
use Revenexx\Services\AdsFeeds;
use Revenexx\Enums\FeedRefPatchDestination;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$adsFeeds = new AdsFeeds($client);

$result = $adsFeeds->adsFeedsUpdate(
    id: '',
    active: true, // optional
    destination: FeedRefPatchDestination::GOOGLEMERCHANTCENTER(), // optional
    feedId: '', // optional
    feedUrl: '', // optional
    label: '', // optional
    market: '', // optional
    metadata: null, // optional
    idempotencyKey: '' // optional
);```
