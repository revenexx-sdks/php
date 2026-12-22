```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsAnnouncements;
use Revenexx\Enums\NewsAnnouncementsListState;
use Revenexx\Enums\NewsAnnouncementsListKind;
use Revenexx\Enums\NewsAnnouncementsListPurpose;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsAnnouncements = new NewsAnnouncements($client);

$result = $newsAnnouncements->newsAnnouncementsList(
    limit: 1, // optional
    offset: 1, // optional
    state: NewsAnnouncementsListState::DRAFT(), // optional
    kind: NewsAnnouncementsListKind::ANNOUNCEMENT(), // optional
    purpose: NewsAnnouncementsListPurpose::SERVICE(), // optional
    author: '' // optional
);```
