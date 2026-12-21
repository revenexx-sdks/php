```php
<?php

use Revenexx\Client;
use Revenexx\Services\Reviews;
use Revenexx\Enums\ReviewsCreateSource;
use Revenexx\Enums\ReviewsCreateState;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$reviews = new Reviews($client);

$result = $reviews->reviewsCreate(
    productId: '',
    rating: '1',
    authorFirstName: '', // optional
    authorLastName: '', // optional
    body: '', // optional
    contactId: '', // optional
    externalId: '', // optional
    externalRefs: [], // optional
    locale: '', // optional
    market: '', // optional
    orderId: '', // optional
    productName: '', // optional
    publishedAt: '2026-01-01T12:00:00Z', // optional
    sku: '', // optional
    source: ReviewsCreateSource::ADMIN(), // optional
    sourceData: [], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    state: ReviewsCreateState::PENDING(), // optional
    title: '', // optional
    idempotencyKey: '' // optional
);```
