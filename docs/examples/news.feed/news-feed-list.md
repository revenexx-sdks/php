```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedList(
    limit: 1, // optional
    offset: 1, // optional
    archived: true, // optional
    locale: '' // optional
);```
