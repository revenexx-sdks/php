# news.announcements

## news-announcements-list

List announcements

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

## news-announcements-create

Write an announcement as a draft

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

## news-announcements-get

Read one announcement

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

$result = $newsAnnouncements->newsAnnouncementsGet(
    id: ''
);```

## news-announcements-update

Change an announcement

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsAnnouncements;
use Revenexx\Enums\AnnouncementChangePriority;
use Revenexx\Enums\AnnouncementChangePurpose;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsAnnouncements = new NewsAnnouncements($client);

$result = $newsAnnouncements->newsAnnouncementsUpdate(
    id: '',
    attachments: [], // optional
    audience: [], // optional
    body: '', // optional
    imageUrl: '', // optional
    locale: '', // optional
    notifyEmail: true, // optional
    notifyPush: true, // optional
    pinnedUntil: '2026-01-01T12:00:00Z', // optional
    priority: AnnouncementChangePriority::NORMAL(), // optional
    productIds: [], // optional
    publishAt: '2026-01-01T12:00:00Z', // optional
    purpose: AnnouncementChangePurpose::SERVICE(), // optional
    requiresAck: true, // optional
    title: '', // optional
    translations: [], // optional
    validFrom: '2026-01-01T12:00:00Z', // optional
    validUntil: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## news-announcements-log

Read the log of an announcement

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

$result = $newsAnnouncements->newsAnnouncementsLog(
    id: ''
);```

## news-announcements-publish

Publish an announcement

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

## news-announcements-receipts

Read who opened an announcement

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

$result = $newsAnnouncements->newsAnnouncementsReceipts(
    id: '',
    limit: 1, // optional
    offset: 1 // optional
);```

## news-announcements-release

Release a waiting announcement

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

$result = $newsAnnouncements->newsAnnouncementsRelease(
    id: '',
    idempotencyKey: '' // optional
);```

## news-announcements-withdraw

Withdraw an announcement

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
