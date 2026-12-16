# reviews.moderation

## reviews-moderation-publish-pending

Publish every waiting review of one star rating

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

$result = $reviewsModeration->reviewsModerationPublishPending(
    rating: 1,
    idempotencyKey: '' // optional
);```

## reviews-moderation-publish

Publish a review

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

$result = $reviewsModeration->reviewsModerationPublish(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## reviews-moderation-reject

Reject a review, or take a published one down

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

$result = $reviewsModeration->reviewsModerationReject(
    id: '',
    reason: '',
    idempotencyKey: '' // optional
);```

## reviews-moderation-reply

Answer a review publicly, or remove the answer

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

## reviews-moderation-summary

Read this app's part of the marketing start page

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
