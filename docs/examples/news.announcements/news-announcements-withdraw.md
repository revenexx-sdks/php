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

$result = $newsAnnouncements->newsAnnouncementsWithdraw(
    id: '',
    idempotencyKey: '' // optional
);```
