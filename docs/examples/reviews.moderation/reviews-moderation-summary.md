```php
<?php

use Revenexx\Client;
use Revenexx\Services\ReviewsModeration;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$reviewsModeration = new ReviewsModeration($client);

$result = $reviewsModeration->reviewsModerationSummary(
    lang: Lang::DE(), // optional
    from: '2026-01-01', // optional
    to: '2026-01-01' // optional
);```
