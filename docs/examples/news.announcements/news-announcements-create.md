```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsAnnouncements;
use Revenexx\Enums\AnnouncementWritePriority;
use Revenexx\Enums\AnnouncementWritePurpose;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsAnnouncements = new NewsAnnouncements($client);

$result = $newsAnnouncements->newsAnnouncementsCreate(
    title: '',
    attachments: [], // optional
    audience: [], // optional
    body: '', // optional
    imageUrl: '', // optional
    locale: '', // optional
    notifyEmail: true, // optional
    notifyPush: true, // optional
    pinnedUntil: '2026-01-01T12:00:00Z', // optional
    priority: AnnouncementWritePriority::NORMAL(), // optional
    productIds: [], // optional
    publishAt: '2026-01-01T12:00:00Z', // optional
    purpose: AnnouncementWritePurpose::SERVICE(), // optional
    requiresAck: true, // optional
    translations: [], // optional
    validFrom: '2026-01-01T12:00:00Z', // optional
    validUntil: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```
