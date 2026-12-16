```php
<?php

use Revenexx\Client;
use Revenexx\Services\TagManagerTags;
use Revenexx\Enums\TagManagerTriggersCreateKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$tagManagerTags = new TagManagerTags($client);

$result = $tagManagerTags->tagManagerTriggersUpdate(
    id: '',
    code: '', // optional
    conditions: [], // optional
    eventName: '', // optional
    kind: TagManagerTriggersCreateKind::PAGEVIEW(), // optional
    name: '', // optional
    idempotencyKey: '' // optional
);```
