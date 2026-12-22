# news.messages

## news-messages-send

Send a message to one recipient

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsMessages;
use Revenexx\Enums\MessageWritePriority;
use Revenexx\Enums\MessageWritePurpose;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsMessages = new NewsMessages($client);

$result = $newsMessages->newsMessagesSend(
    audience: [],
    title: '',
    attachments: [], // optional
    body: '', // optional
    imageUrl: '', // optional
    locale: '', // optional
    notifyEmail: true, // optional
    notifyPush: true, // optional
    pinnedUntil: '2026-01-01T12:00:00Z', // optional
    priority: MessageWritePriority::NORMAL(), // optional
    productIds: [], // optional
    publishAt: '2026-01-01T12:00:00Z', // optional
    purpose: MessageWritePurpose::SERVICE(), // optional
    requiresAck: true, // optional
    translations: [], // optional
    validFrom: '2026-01-01T12:00:00Z', // optional
    validUntil: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```
