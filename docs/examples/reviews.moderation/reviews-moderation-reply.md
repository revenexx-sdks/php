```php
<?php

use Revenexx\Client;
use Revenexx\Services\ReviewsModeration;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$reviewsModeration = new ReviewsModeration($client);

$result = $reviewsModeration->reviewsModerationReply(
    id: '',
    reply: '', // optional
    idempotencyKey: '' // optional
);```
