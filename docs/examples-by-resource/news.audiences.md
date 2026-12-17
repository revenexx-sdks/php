# news.audiences

## news-audiences-preview

Count the reach of a draft

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsAudiences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsAudiences = new NewsAudiences($client);

$result = $newsAudiences->newsAudiencesPreview(
    announcementId: '' // optional
);```
