```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsAnnouncements;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsAnnouncements = new NewsAnnouncements($client);

$result = $newsAnnouncements->newsAnnouncementsPublish(
    id: '',
    publishAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```
